<?php
/**
 * Dữ liệu mẫu lấy từ bản thiết kế: ảnh dự phòng khi sản phẩm/danh mục chưa có ảnh trong WordPress.
 * Khi đã gán ảnh đại diện thật cho sản phẩm/danh mục, theme ưu tiên ảnh thật.
 */
defined('ABSPATH') || exit;

function dd_seed_products() {
	return array(
		'SP001' => array('name' => 'Pizza Hải Sản Xốt Pesto', 'cat' => 'pizza', 'price' => 219000, 'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrC3qSOpM_BcOIBSF9Oo1IZ7Q0NDxBtTlfsqLjqqPNT2kG1PGXjq7Rh_31Xj2Ekr-KLmzdc3VRHjmS55Z86QQP6xyZ2vEfbkahHJIoHDbWPBRxKmiOlD_fE6a8tr6v64wAuGxZ_69wh5esN2sMlPg78gMTuU_nPITLAdkWvF9IJ2Dpn4p6IE92aOOn7O1NWYvrYMVaubvmdOrNn5JRO42m7UFeX6l6-sgfz6zagn0z9sixI54PXN'),
		'SP002' => array('name' => 'Pizza Pepperoni Truyền Thống', 'cat' => 'pizza', 'price' => 169000, 'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrALmgbhECxcmYPnop39K-IIqgVTrgiDhjXFPEsKoaD3DsbfJSqxPug88JmygoqRGG5rWs-VWWmhpKWVY5_yr40q5J4Weh0zsc2ZyDB1Sc_thySZKIwrS_19vFX_mWb-6feDjBt0gKw916sb-hueJJ0Va5CK65LpL4g5KLU2XfsRT8JZMawU0uLnKvhMWefg_P22t2xPvdyBgWmlIIZC52O2anIOxT1ncPQhWnnO7Es7CF4depJW2Kntbg'),
		'SP003' => array('name' => 'Combo Tiệc Nhóm 4 Người', 'cat' => 'combo', 'price' => 349000, 'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrBDWsrKdtaF3PDxSlR7Bb7j2GV_k0Q_N5_3uTbxQFuvxleWiFmGT7xVM3rIs34D-CSUPSOf3g7aJ4il5UZDnUYKJaAIPXw9TuTS1Vpl3St1_YxPGEaJWMI4l4az8LEKvrzWIQ7bHSan6dlGoXxJejVHZcznayBVxQbJLJbRy7eBGLdCpli-tx6WQ9s6vdnMr0N5I8wRwJ8cn0U8niq_xmHpSnjbXJfUKVOIqSVP58ODVr0HwNU'),
		'SP004' => array('name' => 'Bánh Mì Bơ Tỏi Phô Mai', 'cat' => 'mon-phu', 'price' => 59000, 'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrAlhspLYumTUQSY3htbIqmyexjXLRbSy2D7FGsT4uMpW2vQIxVRYLlZ8xGeHal8b5hzs3K3YkXNFjGYaZ33OhIDgFlvkVshRsfZWXsHtUvowshxql4kCUbH5OzYSiUX5WfnyaFxAsHFES47PSuuWf9D9tLkRw-mrrOeGam29i9n8Crey9dLzyn0Eg6uMamMRt1XjZxyDNfAQMiAZxfnPybhYQjPYGdc5Gd5qa_77c8dMCgZPfLvDXvJncql'),
		'SP005' => array('name' => 'Cánh Gà Nướng BBQ (6 miếng)', 'cat' => 'ga', 'price' => 119000, 'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrChbo7-sXc-9tDxZV4Z1rd3S_4_ByxDfW0sjM_7VDuWm7OKBgAZ9I6VTcsYwBR71Wbqq7YgVOaDGnRWH7hRPWbAiY7Xjl58y9IQ8jXcFHOYqcEL4hFbMInzE-NVF-fryAyhOEJaG7k0ddcJlxcEG3bHIF-QLjPwA982Nhf5lJejAQjMjXwCGIp_NmpSbme6XWWrJkV2zsDQYYfTyQQyWrFDNejM2z1Q7iyNSnPaXTmG1qAVAhXb'),
		'SP006' => array('name' => 'Coca-Cola Chai Lớn 1.5L', 'cat' => 'do-uong', 'price' => 39000, 'image' => dd_asset('images/do-uong.png')),
		'SP007' => array('name' => 'Bánh Socola Tan Chảy', 'cat' => 'trang-mieng', 'price' => 49000, 'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrDurpaMOJcInjimoVnoYQ7oq92qG9rMrOFII7hTOTc7D-a9EYA5SMvwrXKH--q8DGV-_it_xS2twISiEEbKkckFLEet16H6fdyOMCHsqLmUBmGQ8khiOTgdgODJfsYtOdhHWaqyTbDIqQ8SurO0C-b6G60Rdf3MqVAtM7qpZIl1tH6l63DhVeqdOOT-4bzalFrh56q3LHWciIbkaeJj-i40URNJbOMeBPvKGQ9GhDF3dNz3rOFN8H2Ng5UX'),
	);
}

function dd_seed_category_images() {
	return array(
		'pizza' => 'https://lh3.googleusercontent.com/aida/ALJJyrC3qSOpM_BcOIBSF9Oo1IZ7Q0NDxBtTlfsqLjqqPNT2kG1PGXjq7Rh_31Xj2Ekr-KLmzdc3VRHjmS55Z86QQP6xyZ2vEfbkahHJIoHDbWPBRxKmiOlD_fE6a8tr6v64wAuGxZ_69wh5esN2sMlPg78gMTuU_nPITLAdkWvF9IJ2Dpn4p6IE92aOOn7O1NWYvrYMVaubvmdOrNn5JRO42m7UFeX6l6-sgfz6zagn0z9sixI54PXN',
		'combo' => 'https://lh3.googleusercontent.com/aida/ALJJyrBDWsrKdtaF3PDxSlR7Bb7j2GV_k0Q_N5_3uTbxQFuvxleWiFmGT7xVM3rIs34D-CSUPSOf3g7aJ4il5UZDnUYKJaAIPXw9TuTS1Vpl3St1_YxPGEaJWMI4l4az8LEKvrzWIQ7bHSan6dlGoXxJejVHZcznayBVxQbJLJbRy7eBGLdCpli-tx6WQ9s6vdnMr0N5I8wRwJ8cn0U8niq_xmHpSnjbXJfUKVOIqSVP58ODVr0HwNU',
		'mon-phu' => 'https://lh3.googleusercontent.com/aida/ALJJyrAlhspLYumTUQSY3htbIqmyexjXLRbSy2D7FGsT4uMpW2vQIxVRYLlZ8xGeHal8b5hzs3K3YkXNFjGYaZ33OhIDgFlvkVshRsfZWXsHtUvowshxql4kCUbH5OzYSiUX5WfnyaFxAsHFES47PSuuWf9D9tLkRw-mrrOeGam29i9n8Crey9dLzyn0Eg6uMamMRt1XjZxyDNfAQMiAZxfnPybhYQjPYGdc5Gd5qa_77c8dMCgZPfLvDXvJncql',
		'ga' => 'https://lh3.googleusercontent.com/aida/ALJJyrChbo7-sXc-9tDxZV4Z1rd3S_4_ByxDfW0sjM_7VDuWm7OKBgAZ9I6VTcsYwBR71Wbqq7YgVOaDGnRWH7hRPWbAiY7Xjl58y9IQ8jXcFHOYqcEL4hFbMInzE-NVF-fryAyhOEJaG7k0ddcJlxcEG3bHIF-QLjPwA982Nhf5lJejAQjMjXwCGIp_NmpSbme6XWWrJkV2zsDQYYfTyQQyWrFDNejM2z1Q7iyNSnPaXTmG1qAVAhXb',
		'do-uong' => dd_asset('images/do-uong.png'),
		'trang-mieng' => 'https://lh3.googleusercontent.com/aida/ALJJyrDurpaMOJcInjimoVnoYQ7oq92qG9rMrOFII7hTOTc7D-a9EYA5SMvwrXKH--q8DGV-_it_xS2twISiEEbKkckFLEet16H6fdyOMCHsqLmUBmGQ8khiOTgdgODJfsYtOdhHWaqyTbDIqQ8SurO0C-b6G60Rdf3MqVAtM7qpZIl1tH6l63DhVeqdOOT-4bzalFrh56q3LHWciIbkaeJj-i40URNJbOMeBPvKGQ9GhDF3dNz3rOFN8H2Ng5UX',
	);
}

function dd_seed_hero_image() {
	return 'https://lh3.googleusercontent.com/aida/ALJJyrCBw7ckxXD_pxSDCvMRPLyXtnw6R4rBOZThbbeVSh2OG4_ulwSPLboByoTB3DJH23I3bMw8X_-ihSR-9o7ArflkZO2x33o4g-NlpK6pCicncg2TeUKhkub5Hwa37az-4HfIyZ3UQJzG864BD6YZukn5KMh8I9A1NADxuIJBsXTP2I7S2vpaLh6qXNmPG4CPZnLkyUuDmbWnedjuX5EoOQBkdZ_firdmS6xKQIo_I5vmC0sygxmHblAuSA';
}
