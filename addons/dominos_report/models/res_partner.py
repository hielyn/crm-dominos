from bisect import bisect_left
from datetime import datetime, timedelta
import uuid
from odoo import api, fields, models


class ResPartner(models.Model):
    _inherit = 'res.partner'

    # 3 trường điểm ngũ phân vị (1-5)
    x_dom_rfm_r = fields.Integer(string='Điểm R (Recency)', readonly=True)
    x_dom_rfm_f = fields.Integer(string='Điểm F (Frequency)', readonly=True)
    x_dom_rfm_m = fields.Integer(string='Điểm M (Monetary)', readonly=True)

    # 4 trường giá trị gốc
    x_dom_rfm_recency_days = fields.Integer(string='Số ngày từ đơn gần nhất', readonly=True)
    x_dom_rfm_order_count = fields.Integer(string='Tổng số đơn đã mua', readonly=True)
    x_dom_rfm_total_spent = fields.Float(string='Tổng chi tiêu (VNĐ)', readonly=True)
    x_dom_rfm_last_computed = fields.Datetime(string='Thời điểm tính RFM', readonly=True)

    # Nhãn phân khúc khách hàng
    x_dom_rfm_segment = fields.Selection([
        ('new', 'Mới'),
        ('regular', 'Thường xuyên'),
        ('vip', 'VIP'),
        ('at_risk', 'At-risk (30-60 ngày)'),
        ('lost', 'Không mua lại'),
    ], string='Phân khúc RFM', readonly=True, index=True)

    # 3 trường phục vụ tái kích hoạt (QT-P3)
    x_dom_opt_out = fields.Boolean(string='Từ chối nhận tin', default=False)
    x_dom_reactivated = fields.Boolean(string='Đã tạo tái kích hoạt', default=False)
    x_dom_reactivation_voucher = fields.Char(string='Mã voucher tái kích hoạt', readonly=True)

    @api.model
    def _cron_compute_rfm(self):
        icp = self.env['ir.config_parameter'].sudo()

        as_of_str = icp.get_param('dominos_report.as_of_date', default=False)
        if as_of_str:
            as_of_date = fields.Date.from_string(as_of_str)
            ref_dt = datetime.combine(as_of_date, datetime.max.time())
        else:
            as_of_date = fields.Date.today()
            ref_dt = fields.Datetime.now()

        at_risk_min = int(icp.get_param('dominos_report.at_risk_min_days', default='30'))
        at_risk_max = int(icp.get_param('dominos_report.at_risk_max_days', default='60'))
        new_max_orders = int(icp.get_param('dominos_report.new_max_orders', default='2'))
        vip_min_orders = int(icp.get_param('dominos_report.vip_min_orders', default='8'))

        confirmed_orders = self.env['sale.order'].search([
            ('state', 'in', ['sale', 'done']),
            ('date_order', '<=', ref_dt),
        ])

        partner_metrics = {}
        for order in confirmed_orders:
            pid = order.partner_id.id
            if not pid:
                continue
            if pid not in partner_metrics:
                partner_metrics[pid] = {
                    'partner': order.partner_id,
                    'last_date': order.date_order,
                    'order_count': 0,
                    'total_spent': 0.0,
                }
            if order.date_order > partner_metrics[pid]['last_date']:
                partner_metrics[pid]['last_date'] = order.date_order
            partner_metrics[pid]['order_count'] += 1
            partner_metrics[pid]['total_spent'] += order.amount_total

        metrics_list = list(partner_metrics.values())
        n = len(metrics_list)
        if n == 0:
            return

        for item in metrics_list:
            delta_days = (ref_dt - item['last_date']).days
            item['recency_days'] = max(0, delta_days)

        # Chấm điểm ngũ phân vị 1-5 cho R
        r_values = sorted(item['recency_days'] for item in metrics_list)
        for item in metrics_list:
            rank_r = bisect_left(r_values, item['recency_days'])
            item['r_score'] = 5 - int(rank_r * 5 / n)

        # Chấm điểm ngũ phân vị 1-5 cho F
        f_values = sorted(item['order_count'] for item in metrics_list)
        for item in metrics_list:
            rank_f = bisect_left(f_values, item['order_count'])
            item['f_score'] = 1 + int(rank_f * 5 / n)

        # Chấm điểm ngũ phân vị 1-5 cho M
        m_values = sorted(item['total_spent'] for item in metrics_list)
        for item in metrics_list:
            rank_m = bisect_left(m_values, item['total_spent'])
            item['m_score'] = 1 + int(rank_m * 5 / n)

        now_ts = fields.Datetime.now()
        todo_type = self.env.ref('mail.mail_activity_data_todo', raise_if_not_found=False)
        partner_model_id = self.env['ir.model']._get_id('res.partner')

        for item in metrics_list:
            partner = item['partner']
            recency = item['recency_days']
            count = item['order_count']

            if recency > at_risk_max:
                segment = 'lost'
            elif at_risk_min <= recency <= at_risk_max:
                segment = 'at_risk'
            elif count <= new_max_orders:
                segment = 'new'
            elif count >= vip_min_orders:
                segment = 'vip'
            else:
                segment = 'regular'

            vals = {
                'x_dom_rfm_r': item['r_score'],
                'x_dom_rfm_f': item['f_score'],
                'x_dom_rfm_m': item['m_score'],
                'x_dom_rfm_recency_days': recency,
                'x_dom_rfm_order_count': count,
                'x_dom_rfm_total_spent': item['total_spent'],
                'x_dom_rfm_segment': segment,
                'x_dom_rfm_last_computed': now_ts,
            }

            # Tái kích hoạt: Khách at-risk + chưa tạo đợt này + không từ chối nhận tin + có email
            if (
                segment == 'at_risk'
                and not partner.x_dom_reactivated
                and not partner.x_dom_opt_out
                and partner.email
            ):
                voucher_code = f"DOM-RE-{uuid.uuid4().hex[:6].upper()}"
                expire_date = as_of_date + timedelta(days=30)
                vals['x_dom_reactivated'] = True
                vals['x_dom_reactivation_voucher'] = voucher_code

                if todo_type:
                    self.env['mail.activity'].create({
                        'activity_type_id': todo_type.id,
                        'res_model_id': partner_model_id,
                        'res_id': partner.id,
                        'user_id': partner.user_id.id or self.env.uid,
                        'summary': f"Tái kích hoạt khách At-risk ({recency} ngày chưa mua)",
                        'note': (
                            f"<p>Khách hàng <b>{partner.name}</b> đã <b>{recency} ngày</b> chưa đặt đơn.</p>"
                            f"<p>MKT kiểm tra ưu đãi và gửi email tái kích hoạt kèm mã voucher duy nhất "
                            f"(dùng 1 lần, hạn 30 ngày đến {expire_date}): <b>{voucher_code}</b>.</p>"
                        ),
                        'date_deadline': as_of_date,
                    })

            partner.write(vals)