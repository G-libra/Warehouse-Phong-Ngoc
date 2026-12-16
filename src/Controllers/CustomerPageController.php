<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\Setting;

final class CustomerPageController
{
    public function aboutPage(Request $request): void
    {
        Response::view('customer/about', [
            'pageTitle'  => 'Giới thiệu',
            'activeMenu' => 'about',
            'company'    => $this->companyInfo(),
        ]);
    }

    public function contactPage(Request $request): void
    {
        Response::view('customer/contact', [
            'pageTitle'  => 'Liên hệ',
            'activeMenu' => 'contact',
            'company'    => $this->companyInfo(),
            'policies'   => $this->policies(),
        ]);
    }

    /**
     * Trang chi tiết Chính sách thanh toán.
     */
    public function policyPaymentPage(Request $request): void
    {
        Response::view('customer/policy-payment', [
            'pageTitle'  => 'Chính sách thanh toán',
            'activeMenu' => 'contact',
            'company'    => $this->companyInfo(),
            'policy'     => [
                'title' => 'Chính Sách Thanh Toán',

                'purpose' =>
                    'Quy định rõ các phương thức thanh toán mà khách hàng có thể sử dụng khi mua hàng tại Công Ty TNHH Phong Ngọc, đảm bảo thuận tiện, minh bạch và an toàn cho cả hai bên.',

                'sections' => [
                    [
                        'title' => '1.1. Các phương thức thanh toán được chấp nhận',
                        'intro' =>
                            'Công ty hỗ trợ đa dạng phương thức thanh toán để khách hàng lựa chọn.',
                        'items' => [
                            [
                                'title' => 'Thanh toán khi nhận hàng (COD)',
                                'content' =>
                                    'Khách hàng thanh toán trực tiếp bằng tiền mặt cho nhân viên giao hàng sau khi đã kiểm tra hàng hóa và xác nhận đơn hàng đúng với đặt hàng. Phương thức này áp dụng cho tất cả khách hàng mua lẻ và khách hàng mua sỉ có giá trị đơn hàng dưới 20.000.000 đồng.',
                            ],
                            [
                                'title' => 'Chuyển khoản ngân hàng',
                                'content' =>
                                    'Khách hàng chuyển khoản vào tài khoản ngân hàng của công ty trước khi giao hàng. Công ty sẽ gửi thông tin tài khoản qua tin nhắn hoặc email sau khi xác nhận đơn hàng. Đối với khách hàng mua sỉ, chuyển khoản được khuyến khích áp dụng.',
                            ],
                            [
                                'title' => 'Thanh toán trực tiếp tại kho',
                                'content' =>
                                    'Khách hàng có thể đến kho của công ty tại địa chỉ 285 Lý Thánh Tông, Đồ Sơn, Hải Phòng để thanh toán bằng tiền mặt hoặc chuyển khoản. Phương thức này áp dụng cho khách hàng có nhu cầu nhận hàng trực tiếp.',
                            ],
                        ],
                    ],

                    [
                        'title' => '1.2. Chính sách thanh toán cho khách hàng mua sỉ (đại lý, cửa hàng)',
                        'intro' =>
                            'Đối với khách hàng doanh nghiệp và đại lý thường xuyên, công ty áp dụng chính sách thanh toán linh hoạt theo kỳ hạn.',
                        'items' => [
                            [
                                'title' => 'Thanh toán trong vòng 7 ngày',
                                'content' =>
                                    'kể từ ngày nhận hàng: áp dụng cho khách hàng đặt hàng lần đầu hoặc có giá trị đơn hàng dưới 50.000.000 đồng.',
                            ],
                            [
                                'title' => 'Thanh toán trong vòng 15 ngày',
                                'content' =>
                                    'kể từ ngày nhận hàng: áp dụng cho khách hàng đã có quan hệ hợp tác từ 3 tháng trở lên và đơn hàng dưới 100.000.000 đồng.',
                            ],
                            [
                                'title' => 'Thanh toán tổng cuối tháng',
                                'content' =>
                                    'áp dụng cho khách hàng đại lý có hợp đồng phân phối chính thức, đã hợp tác trên 6 tháng và có giá trị đơn hàng từ 100.000.000 đồng trở lên.',
                            ],
                        ],
                    ],

                    [
                        'title' => '1.3. Lưu ý quan trọng',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Mọi giao dịch thanh toán đều được xuất hóa đơn theo quy định của pháp luật về kế toán và thuế hiện hành. Khách hàng có quyền yêu cầu cung cấp hóa đơn, chứng từ cho mỗi đơn hàng.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Đối với các đơn hàng có giá trị từ 200.000.000 đồng trở lên, công ty yêu cầu khách hàng ký kết hợp đồng mua bán trước khi giao hàng.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Công ty không chấp nhận thanh toán bằng séc hoặc các phương thức không được liệt kê ở trên trừ khi có thỏa thuận trước bằng văn bản.',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Trang chi tiết Chính sách vận chuyển.
     */
    public function policyShippingPage(Request $request): void
    {
        Response::view('customer/policy-shipping', [
            'pageTitle'  => 'Chính sách vận chuyển',
            'activeMenu' => 'contact',
            'company'    => $this->companyInfo(),
            'policy'     => [
                'title' => 'Chính Sách Vận Chuyển',

                'purpose' =>
                    'Đảm bảo hàng hóa (bia, nước ngọt, nước khoáng và các loại đồ uống) được vận chuyển an toàn, đúng thời gian và đúng địa điểm đến tay khách hàng, đồng thời tuân thủ các quy định pháp luật về an toàn thực phẩm trong quá trình bảo quản và vận chuyển.',

                'sections' => [
                    [
                        'title' => '2.1. Phạm vi và thời gian giao hàng',
                        'intro' => '',
                        'items' => [
                            [
                                'title' =>
                                    'Khu vực nội thành Hải Phòng (quận Đồ Sơn, Lê Chân, Ngô Quyền, Hồng Bàng)',
                                'content' =>
                                    'Giao hàng trong vòng 24 giờ kể từ khi xác nhận đơn hàng. Miễn phí vận chuyển cho đơn hàng từ 1.000.000 đồng trở lên. Đơn hàng dưới 1.000.000 đồng phí vận chuyển là 30.000 đồng.',
                            ],
                            [
                                'title' => 'Các khu vực khác thuộc Hải Phòng',
                                'content' =>
                                    'Giao hàng trong vòng 48 giờ. Phí vận chuyển được tính theo khoảng cách thực tế, thông báo cụ thể khi xác nhận đơn hàng.',
                            ],
                            [
                                'title' => 'Các tỉnh thành lân cận (Quảng Ninh, Thái Bình, Nam Định)',
                                'content' =>
                                    'Giao hàng trong vòng 2-3 ngày làm việc. Phí vận chuyển thỏa thuận theo từng đơn hàng.',
                            ],
                        ],
                    ],

                    [
                        'title' => '2.2. Quy cách đóng gói và bảo quản trong vận chuyển',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Công ty cam kết đóng gói hàng hóa theo đúng quy cách: bia và nước ngọt được đóng trong thùng carton hoặc khay nhựa nguyên đai, nguyên kiện. Nước khoáng và đồ uống các loại được xếp gọn gàng, cố định trong thùng xe để tránh va đập, đổ vỡ.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Trong quá trình vận chuyển, hàng hóa được bảo quản ở điều kiện nhiệt độ và độ ẩm phù hợp, đảm bảo không làm ảnh hưởng đến chất lượng sản phẩm. Xe vận chuyển được che phủ, tránh ánh nắng trực tiếp và mưa ẩm.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Không vận chuyển chung hàng hóa đồ uống với các loại vật tư, hóa chất có thể gây nhiễm chéo ảnh hưởng đến chất lượng và an toàn thực phẩm.',
                            ],
                        ],
                    ],

                    [
                        'title' => '2.3. Quy trình giao nhận',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => 'Bước 1',
                                'content' =>
                                    'Công ty liên hệ xác nhận đơn hàng, thời gian giao hàng và địa chỉ giao hàng.',
                            ],
                            [
                                'title' => 'Bước 2',
                                'content' =>
                                    'Nhân viên giao hàng vận chuyển hàng đến địa chỉ đã thống nhất.',
                            ],
                            [
                                'title' => 'Bước 3',
                                'content' =>
                                    'Khách hàng kiểm tra hàng hóa (số lượng, chủng loại, tình trạng bên ngoài của sản phẩm) trước khi ký nhận.',
                            ],
                            [
                                'title' => 'Bước 4',
                                'content' =>
                                    'Khách hàng ký biên bản giao nhận và thanh toán theo phương thức đã chọn.',
                            ],
                            [
                                'title' => 'Bước 5',
                                'content' =>
                                    'Nhân viên giao hàng cung cấp hóa đơn và phiếu giao hàng cho khách hàng.',
                            ],
                        ],
                    ],

                    [
                        'title' => '2.4. Lưu ý đặc biệt đối với sản phẩm có cồn (bia)',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Theo quy định của pháp luật Việt Nam về kinh doanh rượu, bia, nhân viên giao hàng có trách nhiệm kiểm tra độ tuổi người nhận. Chỉ giao hàng cho người từ đủ 18 tuổi trở lên. Trường hợp người nhận hàng không đủ tuổi, nhân viên giao hàng có quyền từ chối giao hàng và hoàn trả đơn hàng về kho. Công ty có trách nhiệm thông báo và sắp xếp lại lịch giao hàng với người đặt hàng.',
                            ],
                        ],
                    ],

                    [
                        'title' => '2.5. Xử lý khi giao hàng không thành công',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Trường hợp lần giao hàng đầu tiên không thành công (khách hàng không có mặt, sai địa chỉ, không liên lạc được), nhân viên giao hàng sẽ liên hệ lại để sắp xếp lịch giao hàng lần 2.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Đơn hàng sẽ được giao tối đa 2 lần. Nếu sau 2 lần giao hàng không thành công mà không có thỏa thuận khác, đơn hàng sẽ bị hủy và hoàn trả về kho.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Khách hàng có thể yêu cầu thay đổi địa chỉ giao hàng trước khi đơn hàng được bàn giao cho đơn vị vận chuyển.',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Trang chi tiết Chính sách kiểm hàng, đổi trả và hoàn tiền.
     */
    public function policyReturnPage(Request $request): void
    {
        Response::view('customer/policy-return', [
            'pageTitle'  => 'Chính sách kiểm hàng, đổi trả và hoàn tiền',
            'activeMenu' => 'contact',
            'company'    => $this->companyInfo(),
            'policy'     => [
                'title' => 'Chính Sách Kiểm Hàng, Đổi Trả và Hoàn Tiền',

                'purpose' =>
                    'Bảo vệ quyền lợi của khách hàng theo quy định của Luật Bảo vệ quyền lợi người tiêu dùng năm 2023, đảm bảo khách hàng được kiểm tra hàng hóa trước khi nhận và được hỗ trợ đổi trả trong các trường hợp chính đáng.',

                'sections' => [
                    [
                        'title' => '3.1. Quyền kiểm tra hàng hóa',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Khách hàng có quyền kiểm tra hàng hóa (số lượng, chủng loại, tình trạng bên ngoài của sản phẩm, hạn sử dụng) trước khi ký nhận và thanh toán.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Nhân viên giao hàng có trách nhiệm hỗ trợ khách hàng kiểm tra hàng hóa trong thời gian hợp lý.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Khách hàng có quyền từ chối nhận hàng nếu hàng hóa không đúng với đơn hàng đã đặt hoặc có dấu hiệu hư hỏng, đổ vỡ do vận chuyển.',
                            ],
                        ],
                    ],

                    [
                        'title' => '3.2. Điều kiện đổi trả hàng',
                        'intro' =>
                            'Khách hàng được hỗ trợ đổi hoặc trả hàng trong các trường hợp sau.',
                        'items' => [
                            [
                                'title' =>
                                    'Sản phẩm bị lỗi, hư hỏng do quá trình vận chuyển',
                                'content' =>
                                    'bia bị bể, nắp chai bị hở, nước ngọt bị móp méo, rò rỉ, v.v.',
                            ],
                            [
                                'title' =>
                                    'Sản phẩm hết hạn sử dụng hoặc cận date',
                                'content' =>
                                    'công ty cam kết không giao hàng hết hạn. Trường hợp phát hiện sản phẩm cận date (dưới 1 tháng), khách hàng có quyền yêu cầu đổi sản phẩm mới.',
                            ],
                            [
                                'title' =>
                                    'Giao sai sản phẩm, sai số lượng hoặc sai loại đồ uống',
                                'content' =>
                                    'so với đơn hàng đã đặt.',
                            ],
                            [
                                'title' =>
                                    'Sản phẩm không đúng với mô tả trên website hoặc trong hợp đồng.',
                                'content' => '',
                            ],
                        ],
                    ],

                    [
                        'title' => '3.3. Thời hạn đổi trả',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Khách hàng có thể yêu cầu đổi trả trong vòng 02 ngày kể từ thời điểm nhận hàng đối với các sản phẩm bị lỗi, hư hỏng do vận chuyển hoặc giao sai.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Đối với sản phẩm cận date hoặc hết hạn, khách hàng có thể yêu cầu đổi trả ngay tại thời điểm kiểm tra hàng hóa khi nhận hàng.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Sau thời hạn trên, công ty vẫn tiếp nhận và giải quyết từng trường hợp cụ thể dựa trên mức độ thiện chí và quan hệ hợp tác.',
                            ],
                        ],
                    ],

                    [
                        'title' => '3.4. Điều kiện để được đổi trả',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Sản phẩm còn nguyên tem, nhãn mác, chưa qua sử dụng và còn nguyên đai, nguyên kiện (đối với trường hợp giao sai hoặc cận date).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Khách hàng cung cấp hóa đơn hoặc phiếu giao hàng để đối chiếu.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Sản phẩm bị lỗi, hư hỏng do vận chuyển cần được thông báo ngay khi nhận hàng hoặc trong thời hạn nêu trên.',
                            ],
                        ],
                    ],

                    [
                        'title' => '3.5. Các trường hợp không áp dụng đổi trả',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Sản phẩm đã qua sử dụng, không còn nguyên đai, nguyên kiện (trừ trường hợp lỗi do vận chuyển).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Sản phẩm bị hư hỏng do lỗi của khách hàng (bảo quản sai cách, làm rơi vỡ, v.v.).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Khách hàng đã ký nhận hàng và không phát hiện lỗi trong thời hạn quy định.',
                            ],
                        ],
                    ],

                    [
                        'title' => '3.6. Quy trình xử lý đổi trả và hoàn tiền',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => 'Bước 1',
                                'content' =>
                                    'Khách hàng liên hệ hotline hoặc email của công ty để thông báo về việc đổi trả, kèm theo hình ảnh sản phẩm lỗi (nếu có).',
                            ],
                            [
                                'title' => 'Bước 2',
                                'content' =>
                                    'Công ty xác nhận thông tin và thống nhất phương án xử lý (đổi hàng mới, bù hàng vào đơn tiếp theo, hoặc hoàn tiền).',
                            ],
                            [
                                'title' => 'Bước 3',
                                'content' =>
                                    'Công ty thu hồi sản phẩm lỗi và thực hiện đổi trả hoặc hoàn tiền trong vòng 03 ngày làm việc kể từ khi xác nhận.',
                            ],
                            [
                                'title' => 'Bước 4',
                                'content' =>
                                    'Hoàn tiền được thực hiện qua chuyển khoản ngân hàng hoặc tiền mặt (tùy theo thỏa thuận).',
                            ],
                        ],
                    ],

                    [
                        'title' => '3.7. Quyền của khách hàng theo Luật Bảo vệ quyền lợi người tiêu dùng 2023',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Theo khoản 1 và điểm đ khoản 2 Điều 30 Luật Bảo vệ quyền lợi người tiêu dùng 2023, khách hàng được đổi sản phẩm mới hoặc trả lại tiền trong trường hợp hết thời gian bảo hành mà không sửa chữa được hoặc đã thực hiện bảo hành từ 03 lần trở lên trong thời hạn bảo hành mà vẫn không khắc phục được lỗi.',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Trang chi tiết Chính sách bảo mật.
     */
    public function policyPrivacyPage(Request $request): void
    {
        Response::view('customer/policy-privacy', [
            'pageTitle'  => 'Chính sách bảo mật',
            'activeMenu' => 'contact',
            'company'    => $this->companyInfo(),
            'policy'     => [
                'title' => 'Chính Sách Bảo Mật',

                'purpose' =>
                    'Đảm bảo thông tin cá nhân của khách hàng được thu thập, xử lý và bảo vệ một cách an toàn, tuân thủ nghiêm ngặt Nghị định số 13/2023/NĐ-CP về bảo vệ dữ liệu cá nhân.',

                'sections' => [
                    [
                        'title' => '4.1. Phạm vi thông tin thu thập',
                        'intro' =>
                            'Công ty chỉ thu thập các thông tin cần thiết cho mục đích cung cấp và hỗ trợ dịch vụ, bao gồm:',
                        'items' => [
                            [
                                'title' => 'Họ và tên, số điện thoại, địa chỉ email, địa chỉ giao hàng.',
                                'content' => '',
                            ],
                            [
                                'title' => 'Thông tin đơn hàng',
                                'content' =>
                                    'sản phẩm đặt mua, số lượng, giá trị đơn hàng, lịch sử giao dịch.',
                            ],
                            [
                                'title' => 'Thông tin thanh toán',
                                'content' =>
                                    'chỉ bao gồm các thông tin cần thiết để xử lý giao dịch (không lưu trữ số thẻ ngân hàng trừ khi có sự đồng ý rõ ràng của khách hàng).',
                            ],
                            [
                                'title' => 'Đối với khách hàng doanh nghiệp',
                                'content' => 'mã số thuế, tên công ty, người đại diện.',
                            ],
                        ],
                    ],

                    [
                        'title' => '4.2. Mục đích sử dụng thông tin',
                        'intro' =>
                            'Thông tin khách hàng được sử dụng cho các mục đích sau:',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Xử lý đơn hàng, giao hàng và thanh toán.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Liên hệ xác nhận đơn hàng, hỗ trợ sau bán hàng và giải quyết khiếu nại.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Cung cấp thông tin về sản phẩm mới, chương trình khuyến mãi (chỉ khi khách hàng đồng ý).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Thống kê, phân tích nội bộ để cải thiện chất lượng dịch vụ.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Tuân thủ các yêu cầu pháp lý của cơ quan nhà nước có thẩm quyền.',
                            ],
                        ],
                    ],

                    [
                        'title' => '4.3. Cam kết bảo mật',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Công ty cam kết không bán, trao đổi hoặc cho thuê thông tin cá nhân của khách hàng cho bất kỳ bên thứ ba nào vì mục đích thương mại.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Thông tin khách hàng chỉ được chia sẻ với các đối tác vận chuyển, đối tác thanh toán và các bên liên quan trực tiếp đến việc thực hiện đơn hàng, và chỉ ở mức tối thiểu cần thiết.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Công ty áp dụng các biện pháp bảo vệ dữ liệu cá nhân theo quy định tại Điều 21 Nghị định 13/2023/NĐ-CP, bao gồm: mã hóa dữ liệu, tường lửa, hạn chế quyền truy cập vào hệ thống dữ liệu cá nhân, và các biện pháp an ninh khác.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Nhân viên của công ty có trách nhiệm bảo mật thông tin khách hàng và chỉ được truy cập thông tin khi có thẩm quyền và vì mục đích công việc.',
                            ],
                        ],
                    ],

                    [
                        'title' => '4.4. Quyền của khách hàng đối với dữ liệu cá nhân',
                        'intro' =>
                            'Theo Nghị định 13/2023/NĐ-CP, khách hàng có các quyền sau:',
                        'items' => [
                            [
                                'title' => 'Quyền được biết',
                                'content' =>
                                    'về việc xử lý dữ liệu cá nhân của mình.',
                            ],
                            [
                                'title' => 'Quyền đồng ý hoặc không đồng ý',
                                'content' =>
                                    'cho phép xử lý dữ liệu cá nhân, trừ trường hợp pháp luật cho phép xử lý mà không cần đồng ý.',
                            ],
                            [
                                'title' => 'Quyền truy cập',
                                'content' =>
                                    'để xem, chỉnh sửa hoặc yêu cầu chỉnh sửa dữ liệu cá nhân của mình.',
                            ],
                            [
                                'title' => 'Quyền rút lại sự đồng ý',
                                'content' =>
                                    'bất cứ lúc nào.',
                            ],
                            [
                                'title' => 'Quyền xóa hoặc yêu cầu xóa',
                                'content' =>
                                    'dữ liệu cá nhân.',
                            ],
                            [
                                'title' => 'Quyền khiếu nại, tố cáo, khởi kiện',
                                'content' =>
                                    'theo quy định của pháp luật.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Để thực hiện các quyền trên, khách hàng có thể liên hệ qua hotline hoặc email của công ty. Công ty có trách nhiệm phản hồi trong vòng 72 giờ kể từ khi nhận được yêu cầu.',
                            ],
                        ],
                    ],

                    [
                        'title' => '4.5. Thời gian lưu trữ dữ liệu',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Dữ liệu cá nhân của khách hàng được lưu trữ trong suốt thời gian khách hàng sử dụng dịch vụ và tối đa 24 tháng sau giao dịch cuối cùng, trừ trường hợp pháp luật yêu cầu lưu trữ lâu hơn.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Sau thời gian này, dữ liệu sẽ được xóa hoặc ẩn danh hóa một cách an toàn.',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Trang chi tiết Điều khoản giao dịch.
     */
    public function policyTermsPage(Request $request): void
    {
        Response::view('customer/policy-terms', [
            'pageTitle'  => 'Điều khoản giao dịch',
            'activeMenu' => 'contact',
            'company'    => $this->companyInfo(),
            'policy'     => [
                'title' => 'Điều Khoản Giao Dịch',

                'purpose' =>
                    'Quy định rõ ràng các điều khoản, điều kiện khi khách hàng đặt hàng và sử dụng dịch vụ trên hệ thống của Công Ty TNHH Phong Ngọc, đảm bảo quyền và nghĩa vụ của cả hai bên theo quy định pháp luật, đặc biệt là Luật Bảo vệ quyền lợi người tiêu dùng năm 2023 và Nghị định 52/2013/NĐ-CP (sửa đổi bởi Nghị định 85/2021/NĐ-CP) về thương mại điện tử.',

                'sections' => [
                    [
                        'title' => '5.1. Điều kiện đặt hàng',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Khách hàng phải cung cấp thông tin chính xác và đầy đủ khi đặt hàng: họ tên, số điện thoại, địa chỉ giao hàng, sản phẩm và số lượng cần mua.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Đối với sản phẩm bia và đồ uống có cồn: khách hàng phải từ đủ 18 tuổi trở lên. Công ty có quyền yêu cầu khách hàng xuất trình giấy tờ tùy thân để xác minh độ tuổi khi cần thiết.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Đơn hàng chỉ được xác nhận khi khách hàng đã nhận được thông báo xác nhận từ công ty qua điện thoại, tin nhắn hoặc email.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Công ty có quyền từ chối đơn hàng nếu nghi ngờ thông tin khách hàng không chính xác hoặc có dấu hiệu gian lận.',
                            ],
                        ],
                    ],

                    [
                        'title' => '5.2. Giá cả và thông tin sản phẩm',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Giá cả sản phẩm được niêm yết công khai trên website và/hoặc thông báo cho khách hàng khi đặt hàng. Giá đã bao gồm thuế giá trị gia tăng (VAT) theo quy định, trừ khi có ghi chú khác.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Công ty cam kết cung cấp thông tin đầy đủ về sản phẩm: tên sản phẩm, thành phần, hạn sử dụng, nhà sản xuất, xuất xứ, và các thông tin bắt buộc trên nhãn hàng hóa theo quy định tại Nghị định 43/2017/NĐ-CP.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Hình ảnh sản phẩm trên website mang tính chất minh họa. Sản phẩm thực tế có thể có sự khác biệt nhỏ về bao bì, nhưng vẫn đảm bảo đúng chủng loại và chất lượng.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Công ty có quyền điều chỉnh giá sản phẩm nhưng sẽ thông báo trước cho khách hàng. Giá tại thời điểm xác nhận đơn hàng là giá cuối cùng và không thay đổi.',
                            ],
                        ],
                    ],

                    [
                        'title' => '5.3. Xác nhận đơn hàng và hợp đồng',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Sau khi khách hàng đặt hàng, công ty sẽ gửi thông báo xác nhận đơn hàng qua điện thoại, tin nhắn hoặc email trong vòng 02 giờ (giờ hành chính).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Đơn hàng được coi là hợp đồng mua bán giữa công ty và khách hàng khi khách hàng nhận được thông báo xác nhận và đồng ý với các điều khoản trong đơn hàng.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Đối với đơn hàng có giá trị từ 200.000.000 đồng trở lên, hai bên sẽ ký kết hợp đồng mua bán bằng văn bản trước khi giao hàng.',
                            ],
                        ],
                    ],

                    [
                        'title' => '5.4. Quyền và nghĩa vụ của khách hàng',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => 'Quyền của khách hàng',
                                'content' =>
                                    'Được cung cấp thông tin đầy đủ, chính xác về sản phẩm và dịch vụ trước khi quyết định mua hàng.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Được kiểm tra hàng hóa trước khi nhận và thanh toán.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Được yêu cầu đổi trả, hoàn tiền theo quy định tại Chính sách đổi trả của công ty.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Được bảo vệ thông tin cá nhân theo quy định tại Chính sách bảo mật.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Được khiếu nại, phản ánh về chất lượng sản phẩm, dịch vụ và được công ty tiếp nhận, giải quyết theo quy định.',
                            ],
                            [
                                'title' => 'Nghĩa vụ của khách hàng',
                                'content' =>
                                    'Cung cấp thông tin chính xác, đầy đủ khi đặt hàng và thanh toán đúng hạn theo thỏa thuận.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Kiểm tra hàng hóa khi nhận hàng và thông báo ngay cho công ty nếu phát hiện lỗi, sai sót.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Tuân thủ các quy định của pháp luật về độ tuổi khi mua đồ uống có cồn.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Không sử dụng dịch vụ của công ty cho các mục đích bất hợp pháp.',
                            ],
                        ],
                    ],

                    [
                        'title' => '5.5. Quyền và nghĩa vụ của công ty',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => 'Quyền của công ty',
                                'content' =>
                                    'Yêu cầu khách hàng cung cấp thông tin chính xác và đầy đủ để xử lý đơn hàng.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Từ chối đơn hàng nếu phát hiện thông tin không chính xác, có dấu hiệu gian lận hoặc khách hàng không đủ điều kiện mua hàng theo quy định pháp luật.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Điều chỉnh giá, chính sách bán hàng nhưng phải thông báo trước cho khách hàng.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Yêu cầu bồi thường thiệt hại nếu khách hàng vi phạm các điều khoản giao dịch gây thiệt hại cho công ty.',
                            ],
                            [
                                'title' => 'Nghĩa vụ của công ty',
                                'content' =>
                                    'Cung cấp sản phẩm đúng chủng loại, số lượng, chất lượng và thời hạn như đã thỏa thuận.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Giao hàng đúng thời gian và địa điểm đã cam kết.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Bảo mật thông tin khách hàng theo Chính sách bảo mật.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Xuất hóa đơn, chứng từ đầy đủ theo quy định pháp luật.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Tiếp nhận và giải quyết khiếu nại, phản ánh của khách hàng trong thời hạn hợp lý.',
                            ],
                        ],
                    ],

                    [
                        'title' => '5.6. Giải quyết tranh chấp',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Mọi tranh chấp phát sinh từ giao dịch giữa khách hàng và công ty sẽ được ưu tiên giải quyết thông qua thương lượng, hòa giải.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Trường hợp không thể giải quyết bằng thương lượng, tranh chấp sẽ được đưa ra giải quyết tại cơ quan có thẩm quyền theo quy định của pháp luật Việt Nam.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Khách hàng có quyền khiếu nại đến các cơ quan bảo vệ quyền lợi người tiêu dùng hoặc khởi kiện ra tòa án có thẩm quyền.',
                            ],
                        ],
                    ],

                    [
                        'title' => '5.7. Điều khoản chung',
                        'intro' => '',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Các điều khoản giao dịch này được áp dụng song song với các chính sách khác của công ty (Chính sách thanh toán, Chính sách vận chuyển, Chính sách đổi trả, Chính sách bảo mật).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Công ty có quyền sửa đổi, bổ sung các điều khoản giao dịch này vào bất kỳ thời điểm nào. Mọi thay đổi sẽ được thông báo công khai trên website và có hiệu lực sau 07 ngày kể từ ngày thông báo.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Việc khách hàng tiếp tục sử dụng dịch vụ sau khi có thay đổi đồng nghĩa với việc khách hàng chấp nhận các điều khoản mới.',
                            ],
                        ],
                    ],

                    [
                        'title' => 'Tổng kết',
                        'intro' =>
                            'Trên đây là nội dung chi tiết của 05 chính sách dành cho khách hàng của Công Ty TNHH Phong Ngọc. Các chính sách này được xây dựng dựa trên các quy định pháp luật hiện hành của Việt Nam:',
                        'items' => [
                            [
                                'title' => '',
                                'content' =>
                                    'Luật Bảo vệ quyền lợi người tiêu dùng số 19/2023/QH15 (có hiệu lực từ 01/7/2024).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Luật Chất lượng sản phẩm, hàng hóa (quy định về kiểm tra chất lượng hàng hóa trước khi giao hàng).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Luật An toàn thực phẩm (quy định về điều kiện bảo quản và vận chuyển đồ uống).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Nghị định 105/2017/NĐ-CP về kinh doanh rượu (quy định về điều kiện kinh doanh, độ tuổi người mua).',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Nghị định 13/2023/NĐ-CP về bảo vệ dữ liệu cá nhân.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Nghị định 52/2013/NĐ-CP (sửa đổi bởi Nghị định 85/2021/NĐ-CP) về thương mại điện tử.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Nghị định 43/2017/NĐ-CP về ghi nhãn hàng hóa.',
                            ],
                            [
                                'title' => '',
                                'content' =>
                                    'Khách hàng có thể đọc và hiểu rõ các chính sách này trước khi quyết định sử dụng dịch vụ. Mọi thắc mắc về chính sách, vui lòng liên hệ hotline hoặc email của Công Ty TNHH Phong Ngọc để được hỗ trợ.',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Trang giỏ hàng riêng của khách hàng.
     *
     * Dữ liệu sản phẩm trong giỏ hiện được lưu ở localStorage
     * phía trình duyệt, nên controller chỉ cần render trang.
     */
    public function cartPage(Request $request): void
    {
        Response::view('customer/cart', [
            'pageTitle'  => 'Giỏ hàng',
            'activeMenu' => 'cart',
        ]);
    }

    /**
     * Thông tin doanh nghiệp dùng chung cho các trang customer.
     *
     * Ưu tiên lấy từ settings để Admin có thể cấu hình sau này.
     */
    private function companyInfo(): array
    {
        return [
            'name' => Setting::get(
                'shop_name',
                'Công Ty TNHH Phong Ngọc'
            ),

            'logo' => Setting::get(
                'shop_logo',
                ''
            ),

            'description' => Setting::get(
                'company_description',
                'Đơn vị cung cấp sản phẩm chất lượng và dịch vụ phục vụ khách hàng.'
            ),

            'address' => Setting::get(
                'company_address',
                ''
            ),

            'phone' => Setting::get(
                'company_phone',
                ''
            ),

            'email' => Setting::get(
                'company_email',
                ''
            ),

            'zalo' => Setting::get(
                'company_zalo',
                ''
            ),

            'map_url' => Setting::get(
                'company_map_url',
                ''
            ),

            'map_embed' => Setting::get(
                'company_map_embed',
                ''
            ),

            'working_hours' => Setting::get(
                'company_working_hours',
                ''
            ),

            'facebook' => Setting::get(
                'company_facebook',
                ''
            ),

            'instagram' => Setting::get(
                'company_instagram',
                ''
            ),
        ];
    }

    /**
     * Các chính sách hiển thị ở cuối trang Liên hệ.
     */
    private function policies(): array
    {
        return [
            [
                'title' => 'Chính sách thanh toán',
                'description' =>
                    'Khách hàng thanh toán theo phương thức được hệ thống hỗ trợ tại thời điểm đặt hàng.',
            ],

            [
                'title' => 'Chính sách vận chuyển',
                'description' =>
                    'Đơn hàng được xử lý và giao theo khu vực, thời gian và điều kiện vận chuyển của công ty.',
            ],

            [
                'title' => 'Chính sách kiểm hàng, đổi trả và hoàn tiền',
                'description' =>
                    'Khách hàng kiểm tra hàng khi nhận và thực hiện đổi trả, hoàn tiền theo chính sách áp dụng cho từng đơn hàng.',
            ],

            [
                'title' => 'Chính sách bảo mật',
                'description' =>
                    'Thông tin tài khoản và thông tin giao dịch của khách hàng được sử dụng cho mục đích cung cấp và hỗ trợ dịch vụ.',
            ],

            [
                'title' => 'Điều khoản giao dịch',
                'description' =>
                    'Việc đặt hàng và sử dụng dịch vụ trên hệ thống được thực hiện theo các điều khoản giao dịch của công ty.',
            ],
        ];
    }
}