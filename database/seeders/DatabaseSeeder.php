<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default Admin User
        User::create([
            'name' => 'Antores',
            'email' => 'admin@hanachan.me',
            'password' => Hash::make('password123'),
        ]);

        // 2. Categories Mock Data
        $categoriesMock = [
            [
                'slug' => 'cozy-life',
                'name' => 'Cozy Life',
                'icon' => 'coffee',
                'color' => 'bg-peach-100 text-peach-700 dark:bg-peach-900/30 dark:text-peach-300',
                'raw_color' => '#FDBA74',
                'description' => 'Những mẩu chuyện nhỏ bình dị, góc chill nhẹ nhàng quanh tách trà và trang sách mỗi ngày.'
            ],
            [
                'slug' => 'anime-reviews',
                'name' => 'Anime Review',
                'icon' => 'tv',
                'color' => 'bg-sakura-100 text-sakura-700 dark:bg-sakura-900/30 dark:text-sakura-300',
                'raw_color' => '#FDA4AF',
                'description' => 'Góc cảm nhận, phân tích các bộ anime/manga ngọt ngào, chữa lành và đầy cảm hứng.'
            ],
            [
                'slug' => 'code-and-tea',
                'name' => 'Code & Tea',
                'icon' => 'code-2',
                'color' => 'bg-honey-100 text-honey-700 dark:bg-honey-900/30 dark:text-honey-300',
                'raw_color' => '#FDE047',
                'description' => 'Nhật ký lập trình, các tips frontend xinh xắn và hành trình học hỏi mỗi ngày.'
            ],
            [
                'slug' => 'art-diary',
                'name' => 'Art Diary',
                'icon' => 'palette',
                'color' => 'bg-coral-100 text-coral-700 dark:bg-coral-900/30 dark:text-coral-300',
                'raw_color' => '#FCA5A5',
                'description' => 'Nơi mình vẽ vời linh tinh, chia sẻ tài nguyên vẽ chibi, palette màu và cảm hứng hội họa.'
            ]
        ];

        $categoryModels = [];
        foreach ($categoriesMock as $catData) {
            $categoryModels[$catData['slug']] = Category::create($catData);
        }

        // 3. Tags Mock Data
        $tagsMock = [
            ['slug' => 'ghibli', 'name' => 'Ghibli', 'size' => 'text-xs'],
            ['slug' => 'gaming', 'name' => 'Gaming', 'size' => 'text-sm'],
            ['slug' => 'laravel', 'name' => 'Laravel', 'size' => 'text-base'],
            ['slug' => 'css-magic', 'name' => 'CSS Magic', 'size' => 'text-sm'],
            ['slug' => 'tailwindcss', 'name' => 'Tailwind', 'size' => 'text-lg'],
            ['slug' => 'cozy', 'name' => 'Cozy', 'size' => 'text-xl'],
            ['slug' => 'setup', 'name' => 'My Setup', 'size' => 'text-sm'],
            ['slug' => 'chill', 'name' => 'Lofi Chill', 'size' => 'text-lg'],
            ['slug' => 'webdev', 'name' => 'Web Dev', 'size' => 'text-base'],
            ['slug' => 'drawing', 'name' => 'Drawing', 'size' => 'text-sm'],
            ['slug' => 'chibi', 'name' => 'Chibi Art', 'size' => 'text-md'],
            ['slug' => 'manga', 'name' => 'Manga Shelf', 'size' => 'text-xs'],
        ];

        $tagModels = [];
        foreach ($tagsMock as $tagData) {
            $tagModels[$tagData['slug']] = Tag::create($tagData);
        }

        // 4. Posts Mock Data
        $postsMock = [
            [
                'title' => 'Góc làm việc Cozy tối giản cho Developer mê Anime',
                'slug' => 'goc-lam-viec-cozy-toi-gian',
                'summary' => 'Chia sẻ cách mình set up một chiếc bàn làm việc ấm cúng với tone màu gỗ tự nhiên, những bé figure xinh xắn và hệ thống ánh sáng dịu mắt giúp tăng 200% năng suất code.',
                'content' => '
                    <p>Xin chào mọi người! 🌸 Có bao giờ bạn cảm thấy chán nản khi nhìn vào chiếc bàn làm việc bừa bộn hay quá "công nghiệp" của mình chưa? Hôm nay mình muốn chia sẻ một chút về quá trình cải tạo góc nhỏ này của mình thành một không gian mang phong cách <strong>Anime Cozy Setup</strong> cực kỳ truyền cảm hứng.</p>
                    
                    <h3>1. Lựa chọn Tone màu chủ đạo</h3>
                    <p>Thay vì sử dụng tông màu đen - xám LED RGB lạnh lẽo, mình chọn tone màu ấm sáng làm chủ đạo:</p>
                    <ul>
                        <li><strong>Mặt bàn:</strong> Gỗ sồi màu sẫm nhẹ mang lại cảm giác mộc mạc, gần gũi.</li>
                        <li><strong>Phụ kiện:</strong> Sử dụng các tấm thảm lót phím chuột màu be (cream) và pastel cam đào.</li>
                        <li><strong>Ánh sáng:</strong> Đèn màn hình có chỉnh nhiệt độ màu ấm (khoảng 3000K) giúp bảo vệ mắt vào ban đêm.</li>
                    </ul>

                    <blockquote>
                        "Một góc làm việc gọn gàng không chỉ giúp bạn tập trung hơn, mà còn là nơi nuôi dưỡng những ý tưởng sáng tạo bé nhỏ mỗi ngày."
                    </blockquote>

                    <h3>2. Góc trang trí Anime "không bị ngợp"</h3>
                    <p>Bí quyết để góc làm việc trông dễ thương nhưng vẫn chuyên nghiệp là <em>không nhồi nhét quá nhiều</em>. Mình chỉ chọn 3 bé figure nhỏ yêu thích (một em Totoro béo tròn, một em Nendoroid của bé Anya và một chậu cây sen đá nhỏ giả đặt cạnh màn hình). Thêm vào đó là một tấm postcard vẽ tay phong cảnh hoàng hôn Ghibli dán trên tường bằng băng keo giấy washi tape.</p>
                    
                    <p>Dưới đây là sơ đồ phối màu và bố trí góc bàn của mình:</p>
                    <div class="my-6 p-4 rounded-xl bg-peach-50 dark:bg-peach-950/40 border border-peach-200 dark:border-peach-900 text-center">
                        <p class="font-bold text-peach-800 dark:text-peach-300">💡 Tip chọn đèn:</p>
                        <p class="text-sm">Hãy thử một bóng đèn vàng ấm công suất nhỏ đặt sau màn hình hoặc một góc bàn. Bạn sẽ bất ngờ vì không gian trở nên ấm cúng như một quán cà phê nhỏ ở Tokyo đấy!</p>
                    </div>

                    <h3>3. Bàn phím cơ & Âm thanh gõ phím</h3>
                    <p>Một chiếc bàn phím cơ custom với keycap màu trà sữa hoặc đào ngọt, sử dụng linear switch bôi trơn kỹ (smooth creamy sound) chính là "chân á". Mỗi khi gõ code, âm thanh phát ra giòn giã nhưng êm dịu giống như tiếng mưa rơi nhẹ trên mái nhà.</p>
                    
                    <p>Hy vọng bài viết này sẽ giúp bạn có thêm chút động lực để dọn dẹp và khoác chiếc áo mới dễ thương cho góc học tập/làm việc của mình nha! Chúc các bạn gõ code thật vui và chill! ☕️</p>
                ',
                'category_slug' => 'cozy-life',
                'tags' => ['cozy', 'setup', 'chill'],
                'image' => 'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-07-01',
                'read_time' => '5 phút',
                'featured' => true,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Cảm nhận anime Frieren: Hành Trình U sầu và Ấm áp của Sự Bất tử',
                'slug' => 'cam-nhan-anime-frieren-hanh-trinh',
                'summary' => 'Vì sao Sousou no Frieren lại là liều thuốc chữa lành tâm hồn tốt nhất trong năm nay? Những bài học sâu sắc về thời gian, ký ức và sự thấu hiểu.',
                'content' => '
                    <p>Có những tác phẩm anime không chinh phục ta bằng những trận chiến hoành tráng, mà bằng những bước chân chậm rãi trên thảm cỏ xanh, bằng tiếng xào xạc của lá rừng và ánh hoàng hôn buông trên thị trấn cổ. <strong>Sousou no Frieren (Frieren: Beyond Journey\'s End)</strong> chính là một tác phẩm kỳ diệu như vậy.</p>
                    
                    <h3>Thời gian của một Elf và sự nuối tiếc</h3>
                    <p>Frieren là một Elf pháp sư có tuổi thọ hàng ngàn năm. Đối với cô, hành trình 10 năm tiêu diệt Ma Vương cùng tổ đội anh hùng chỉ như một cái chớp mắt thoáng qua. Chỉ khi anh hùng Himmel qua đời vì tuổi già, Frieren mới rơi những giọt nước mắt muộn màng và nhận ra cô đã bỏ lỡ cơ hội để thấu hiểu một con người.</p>

                    <blockquote>
                        "Con người thật ngắn ngủi... Tại sao mình lại không cố gắng hiểu họ nhiều hơn chứ?"
                    </blockquote>

                    <h3>Tình yêu thương gửi gắm qua những phép thuật "vô dụng"</h3>
                    <p>Khác với những pháp sư theo đuổi ma pháp hủy diệt, phép thuật mà Frieren yêu thích nhất lại là: phép thuật biến ra đồng hoa hướng dương, phép thuật làm sạch rỉ sét trên tượng đồng, hay phép thuật tìm kiếm chiếc nhẫn bị mất. Những phép thuật nhỏ nhặt ấy chính là cách cô lưu giữ những kỷ niệm ấm áp với Himmel, Eisen và Heiter.</p>
                    
                    <div class="my-6 border-l-4 border-sakura-400 pl-4 italic text-muted-855 dark:text-muted-300">
                        Mỗi tập phim như một bản nhạc Lofi êm đềm buổi tối muộn. Nó nhắc nhở chúng ta trân quý những khoảnh khắc đời thường, những cuộc trò chuyện vụn vặt với người thân yêu trước khi thời gian lấy họ đi mất.
                    </div>

                    <p>Nếu bạn chưa xem, hãy pha ngay một tách trà mật ong nóng, cuộn mình trong chăn ấm và đón nhận hành trình tuyệt đẹp này nhé! 🌸</p>
                ',
                'category_slug' => 'anime-reviews',
                'tags' => ['ghibli', 'chill', 'manga'],
                'image' => 'https://images.unsplash.com/photo-1578632767115-351597cf2477?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-06-25',
                'read_time' => '7 phút',
                'featured' => true,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Cách tạo hiệu ứng "Sakura Petals Falling" mượt mà bằng CSS & Javascript',
                'slug' => 'cach-tao-hieu-ung-sakura-petals',
                'summary' => 'Hướng dẫn chi tiết code hiệu ứng lá hoa anh đào rơi tự do, nghiêng lắc sinh động mà không làm ảnh hưởng tới hiệu năng render của trình duyệt.',
                'content' => '
                    <p>Hi mọi người! Để website blog cá nhân mang đậm phong cách anime cozy thì hiệu ứng hoa đào rơi nhẹ (Sakura Petals Falling) là một chi tiết không thể thiếu. Hôm nay mình sẽ hướng dẫn các bạn cách tự code hiệu ứng này bằng CSS Keyframes kết hợp một chút Javascript để render ngẫu nhiên nhé!</p>
                    
                    <h3>1. Ý tưởng cốt lõi</h3>
                    <p>Chúng ta sẽ tạo ra các phần tử cánh hoa (petals) bằng CSS/SVG độc lập, sau đó cho chúng di chuyển từ trên xuống dưới màn hình kèm theo hiệu ứng xoay (rotate) và đung đưa qua lại (sway) nhờ hai chuyển động CSS đồng thời:</p>
                    
                    <pre><code class="language-css">@keyframes fall {
  0% { transform: translateY(-10px) rotate(0deg); }
  100% { transform: translateY(100vh) rotate(360deg); }
}
@keyframes sway {
  0%, 100% { margin-left: 0px; }
  50% { margin-left: 50px; }
}</code></pre>

                    <h3>2. Tối ưu hiệu năng (Core Web Vitals)</h3>
                    <p>Để hiệu ứng chạy mượt mà ở tần số quét 120Hz trên các thiết bị di động mà không gây tụt FPS:</p>
                    <ul>
                        <li>Sử dụng thuộc tính <code>transform3d</code> hoặc <code>will-change: transform</code> để kích hoạt tăng tốc phần cứng (Hardware Acceleration).</li>
                        <li>Giới hạn số lượng cánh hoa đồng thời trên màn hình tối đa khoảng 15-25 cánh.</li>
                        <li>Sử dụng SVG thay vì ảnh PNG nặng nề để cánh hoa sắc nét ở mọi độ phân giải.</li>
                    </ul>

                    <p>Trong blog này, mình đã đóng gói hiệu ứng này thành một component Blade cực xịn. Bạn chỉ cần bật nó lên và màn hình sẽ ngập tràn sắc hồng ấm áp cực đáng yêu luôn!</p>
                ',
                'category_slug' => 'code-and-tea',
                'tags' => ['css-magic', 'tailwindcss', 'webdev'],
                'image' => 'https://images.unsplash.com/photo-1522441815192-d9f04eb0615c?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-06-20',
                'read_time' => '6 phút',
                'featured' => true,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Vẽ Chibi đơn giản: 5 bước vẽ mắt lấp lánh cho người mới bắt đầu',
                'slug' => 've-chibi-don-gian-mat-lap-lanh',
                'summary' => 'Hướng dẫn chi tiết từng bước vẽ mắt nhân vật chibi to tròn, long lanh như chứa cả bầu trời sao. Phù hợp cho các bạn vẽ trên Procreate hoặc bảng vẽ vẽ máy.',
                'content' => '
                    <p>Chào các bạn yêu vẽ! 🎨 Một trong những yếu tố quyết định độ đáng yêu của nhân vật chibi chính là đôi mắt. Hôm nay mình sẽ hướng dẫn các bạn các bước vẽ đôi mắt anime chibi lấp lánh cực kỳ dễ thương nhé!</p>
                    
                    <h3>Bước 1: Vẽ phác thảo hình dáng quả trứng nằm ngang</h3>
                    <p>Đầu mắt hơi tròn và đuôi mắt hơi xếch nhẹ lên. Đừng vẽ mí mắt quá sắc, hãy bo tròn nhẹ các góc để mắt trông hiền và cưng hơn.</p>
                    
                    <h3>Bước 2: Tô màu nền mắt (Base Color)</h3>
                    <p>Chọn một tone màu ấm như hồng sakura, nâu mật ong hay xanh bạc hà nhạt. Tô kín phần tròng mắt dưới đường viền mi đen.</p>
                    
                    <h3>Bước 3: Đổ bóng nửa trên (Shadow)</h3>
                    <p>Sử dụng cọ mềm (Soft Brush) với màu đậm hơn màu nền một chút, tô phủ 1/2 phía trên tròng mắt để tạo chiều sâu.</p>
                    
                    <h3>Bước 4: Thêm điểm sáng lấp lánh (Highlights)</h3>
                    <p>Đây là bước kỳ diệu nhất! Hãy chấm một vòng tròn trắng lớn ở góc trên bên trái, và 2-3 đốm trắng nhỏ li ti ở góc dưới đối diện. Bạn có thể thêm một ngôi sao nhỏ lấp lánh vào tròng mắt để tạo cảm giác mắt long lanh như bầu trời đêm.</p>

                    <blockquote>
                        💡 Mẹo nhỏ: Hãy để layer highlight ở chế độ hòa trộn Add (Luminosity) hoặc Screen để các đốm sáng thực sự nổi bật!
                    </blockquote>

                    <p>Chúc bạn thực hành thành công và vẽ ra những em bé chibi thật đáng yêu nha!</p>
                ',
                'category_slug' => 'art-diary',
                'tags' => ['drawing', 'chibi'],
                'image' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-06-15',
                'read_time' => '4 phút',
                'featured' => false,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Top 5 bộ Anime Cozy chữa lành thích hợp xem vào ngày mưa',
                'slug' => 'top-5-anime-cozy-chua-lanh-ngay-mua',
                'summary' => 'Những ngày mưa rả rích, không gì tuyệt vời hơn là cuộn mình trong chăn, uống cacao nóng và xem những thước phim ấm áp này.',
                'content' => '
                    <p>Nếu bạn đang tìm kiếm những giây phút bình yên tuyệt đối sau một ngày làm việc mệt mỏi, hãy lưu lại ngay danh sách 5 bộ anime cozy siêu ngọt ngào này nhé!</p>
                    
                    <h3>1. Yuru Camp (Laid-Back Camp)</h3>
                    <p>Anime về cắm trại mùa đông của những cô gái dễ thương. Từ tiếng lửa trại bập bùng, nồi lẩu nghi ngút khói đến cảnh núi Phú Sĩ tuyết phủ trắng xóa. Bạn sẽ muốn xách ba lô lên và đi cắm trại ngay lập tức!</p>
                    
                    <h3>2. Natsume Yuujinchou</h3>
                    <p>Hành trình trả lại tên cho các yêu quái của cậu bé hiền lành Natsume cùng chú mèo béo ú đáng yêu Nyanko-sensei. Phim mang một sắc thái dịu dàng, u sầu nhưng ngập tràn tình yêu thương và sự thấu cảm giữa con người và yêu quái.</p>
                    
                    <h3>3. Non Non Biyori</h3>
                    <p>Cuộc sống thôn quê bình dị của 5 học sinh ở một ngôi làng nhỏ. Phim tràn ngập âm thanh thiên nhiên: tiếng ve kêu mùa hè, tiếng gió vi vu trên cánh đồng lúa chín và những trò đùa con trẻ ngốc nghếch dễ thương.</p>
                    
                    <blockquote>
                        "Nyanpasu~!" - Câu chào huyền thoại của bé Renge sẽ làm tan chảy bất cứ trái tim sắt đá nào.
                    </blockquote>

                    <h3>4. Barakamon</h3>
                    <p>Một nhà thư pháp trẻ kiêu ngạo bị "trục xuất" ra một hòn đảo xa xôi để tìm lại bản ngã. Tại đây, anh gặp những người dân đảo mộc mạc và cô bé tinh nghịch Naru, giúp anh nhận ra giá trị thực sự của cuộc sống.</p>

                    <h3>5. Poco\'s Udon World</h3>
                    <p>Câu chuyện ấm lòng giữa một chàng trai thiết kế web trở về quê hương và một cậu bé chồn biến hình (tanuki) thích ăn udon. Bộ phim mang lại cảm giác thân thương của gia đình và tình yêu quê hương xứ sở.</p>
                ',
                'category_slug' => 'anime-reviews',
                'tags' => ['ghibli', 'chill'],
                'image' => 'https://images.unsplash.com/photo-1515694346937-94d85e41e6f0?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-06-10',
                'read_time' => '8 phút',
                'featured' => false,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Tại sao mình chuyển đổi toàn bộ dự án cá nhân sang Tailwind CSS v4',
                'slug' => 'tai-sao-chuyen-doi-tailwind-css-v4',
                'summary' => 'Đánh giá chân thực về Tailwind v4: Nhanh hơn, cấu hình hoàn toàn bằng CSS, loại bỏ tailwind.config.js và những tính năng nhỏ cực kỳ đáng giá.',
                'content' => '
                    <p>Tailwind CSS v4 đã chính thức ra mắt và đem lại một cuộc cách mạng nhỏ trong cách chúng ta viết CSS tiện ích. Dưới đây là những lý do mình quyết định nâng cấp chiếc blog nhỏ này lên phiên bản v4.</p>
                    
                    <h3>1. Tải siêu nhanh với Engine biên dịch mới (Rust)</h3>
                    <p>Thời gian build dự án giảm xuống rõ rệt từ vài giây xuống chỉ còn vài mili-giây. Vite kết hợp với Tailwind v4 mang lại trải nghiệm hot-reload mượt mà như lướt trên bơ.</p>
                    
                    <h3>2. Không còn file tailwind.config.js</h3>
                    <p>Toàn bộ cấu hình theme, màu sắc, font chữ giờ đây được định nghĩa trực tiếp bên trong file CSS của bạn bằng cú pháp <code>@theme</code> chuẩn CSS:</p>
                    <pre><code class="language-css">@theme {
  --color-primary: #F97316;
  --font-sans: "Quicksand", sans-serif;
}</code></pre>

                    <p>Điều này giúp giảm thiểu việc chuyển qua lại giữa các file cấu hình và giữ cho dự án sạch sẽ hơn rất nhiều.</p>
                    
                    <h3>3. Tự động tìm kiếm nguồn lớp (Auto-source)</h3>
                    <p>Tailwind v4 tự động quét toàn bộ thư mục mà không cần chúng ta phải khai báo mảng `content` thủ công trong JS. Rất tiện cho các dự án Laravel Blade!</p>
                ',
                'category_slug' => 'code-and-tea',
                'tags' => ['tailwindcss', 'laravel', 'webdev'],
                'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-06-05',
                'read_time' => '5 phút',
                'featured' => false,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Nhật ký trồng sen đá bên bậu cửa sổ phòng ngủ',
                'slug' => 'nhat-ky-trong-sen-da-ben-bau-cua',
                'summary' => 'Kinh nghiệm xương máu của một lập trình viên tập tành làm vườn: Cách cứu sống những chậu sen đá bị úng rễ và bí quyết trộn đất tơi xốp.',
                'content' => '
                    <p>Chào cả nhà! Ngoài viết code và xem anime, mình có một đam mê nhỏ khác là chăm sóc những em sen đá nhỏ trên bậu cửa sổ. Đây là bài viết ghi lại hành trình "lên đời" làm nông dân của mình.</p>
                    
                    <h3>Nỗi đau mang tên "Úng nước"</h3>
                    <p>Lần đầu tiên mua sen đá về, vì quá yêu thích nên ngày nào mình cũng tưới nước cho em nó. Kết quả là chỉ sau một tuần, lá sen đá bắt đầu nhũn đen và rụng sạch rễ. Đó là lúc mình rút ra bài học lớn nhất: <strong>Sen đá cần đất thoát nước tốt, chứ không cần nước tưới liên tục!</strong></p>

                    <h3>Công thức trộn đất "bất bại" của mình</h3>
                    <p>Sau nhiều lần thất bại, mình tự đúc kết ra công thức đất tơi xốp:</p>
                    <ul>
                        <li>40% Đá Perlite (giúp thoáng khí rễ)</li>
                        <li>30% Đá Pumice (hút ẩm dư thừa)</li>
                        <li>20% Xỉ than lọc sạch hoặc đất hữu cơ dinh dưỡng</li>
                        <li>10% Phân trùn quế</li>
                    </ul>

                    <p>Chúc bậu cửa sổ của bạn sẽ luôn ngập tràn những đóa hoa sen đá mập mạp và rực rỡ dưới nắng ấm nhé! ☀️</p>
                ',
                'category_slug' => 'cozy-life',
                'tags' => ['cozy', 'chill'],
                'image' => 'https://images.unsplash.com/photo-1517089596392-db99000c14ee?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-05-28',
                'read_time' => '4 phút',
                'featured' => false,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Học vẽ màu nước phong cảnh Ghibli: Từng bước tô màu mây trôi bồng bềnh',
                'slug' => 'hoc-ve-mau-nuoc-ghibli-may-troi',
                'summary' => 'Làm sao để vẽ được những đám mây trắng xốp trên nền trời xanh thẳm đặc trưng của Ghibli? Hướng dẫn kỹ thuật đắp màu ẩm trên ẩm.',
                'content' => '
                    <p>Những đám mây trong anime Ghibli luôn mang một vẻ đẹp huyền ảo, bồng bềnh tựa như giấc mơ. Hôm nay, chúng ta cùng lôi cọ và màu nước ra để thử vẽ một góc trời Ghibli nhỏ xinh nhé!</p>
                    
                    <h3>Kỹ thuật "Wet on Wet" (Ướt trên ướt)</h3>
                    <p>Để tạo sự lan màu mềm mại của bầu trời, đầu tiên hãy dùng cọ bản lớn quét một lớp nước sạch lên giấy vẽ màu nước (nên dùng giấy 100% cotton để giữ ẩm lâu hơn).</p>
                    
                    <p>Sau đó, loang màu xanh lam (Cerulean Blue) từ trên đỉnh giấy nhạt dần xuống dưới. Chừa trống lại những khoảng giấy trắng có hình dáng đám mây.</p>
                    
                    <h3>Tạo bóng cho mây</h3>
                    <p>Đám mây không chỉ có màu trắng. Hãy pha màu tím nhạt (mix giữa tím và một chút xanh) tô vào phần chân đám mây để tạo độ khối dày dặn và chiều sâu.</p>
                ',
                'category_slug' => 'art-diary',
                'tags' => ['drawing', 'ghibli', 'chill'],
                'image' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-05-18',
                'read_time' => '6 phút',
                'featured' => false,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Review game Animal Crossing: New Horizons sau 500 giờ chơi',
                'slug' => 'review-animal-crossing-new-horizons',
                'summary' => 'Đảo hoang của mình đã biến đổi thế nào? Tóm tắt những điều khiến tựa game này trở thành một trong những game ấm cúng, thư giãn nhất lịch sử.',
                'content' => '
                    <p>Thấm thoát mà mình đã dành hơn 500 giờ để chăm sóc hòn đảo nhỏ trong <strong>Animal Crossing: New Horizons (ACNH)</strong>. Hôm nay mình muốn viết một bài đánh giá nhỏ về tựa game "quốc dân" mang lại sự bình yên này.</p>
                    
                    <h3>Hòn đảo trong mơ - Nơi bạn làm chủ thời gian</h3>
                    <p>Trong game, thời gian trôi theo thời gian thực ngoài đời thực. Bạn có thể nghe tiếng chim hót buổi sáng, bắt bướm trưa nắng, ngắm hoàng hôn đỏ rực và đi dạo bãi biển nhặt sò ban đêm. Game không hề ép buộc bạn làm nhiệm vụ, bạn tự do trang trí hòn đảo của mình theo bất kỳ phong cách nào.</p>

                    <blockquote>
                        "ACNH giống như một tách trà chamomile ấm vào buổi tối. Nó xoa dịu mọi căng thẳng và đưa bạn về một thế giới ngây ngô, tươi đẹp."
                    </blockquote>
                ',
                'category_slug' => 'cozy-life',
                'tags' => ['gaming', 'cozy', 'chill'],
                'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-05-10',
                'read_time' => '9 phút',
                'featured' => false,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Sổ tay CSS: Cách tạo hiệu ứng viền vẽ tay (Hand-drawn Border) cực xinh',
                'slug' => 'css-hand-drawn-border-xinh',
                'summary' => 'Sử dụng border-radius nâng cao để tạo ra những đường viền không hoàn hảo, mang hơi hướng handmade mộc mạc cho thẻ card của bạn.',
                'content' => '
                    <p>Thông thường, các góc bo tròn của thẻ card sử dụng thuộc tính <code>border-radius: 8px</code> trông rất vuông vắn và công nghiệp. Để tạo cảm giác nét vẽ tay mộc mạc cho blog này, mình đã dùng một kỹ thuật CSS thú vị.</p>
                    
                    <h3>Sử dụng border-radius 8 điểm</h3>
                    <p>Trình duyệt cho phép định nghĩa border-radius với 8 giá trị khác nhau phân tách bằng dấu gạch chéo <code>/</code> để bo các góc không đối xứng:</p>
                    <pre><code class="language-css">.handwritten-card {
  border-radius: 255px 15px 225px 15px / 15px 225px 15px 255px;
  border: 3px solid #3B2F2F;
}</code></pre>
                    
                    <p>Công thức này tạo ra các cạnh hơi cong vẹo nhẹ tự nhiên như một tờ giấy được cắt thủ công bằng kéo. Hãy thử áp dụng cho blog của bạn nhé!</p>
                ',
                'category_slug' => 'code-and-tea',
                'tags' => ['css-magic', 'webdev'],
                'image' => 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-04-29',
                'read_time' => '4 phút',
                'featured' => false,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Cảm nhận Anime "Lời Thì Thầm Của Trái Tim" (Whisper of the Heart)',
                'slug' => 'cam-nhan-whisper-of-the-heart',
                'summary' => 'Bộ phim Ghibli truyền cảm hứng nhất về ước mơ tuổi trẻ, những nỗ lực mài giũa viên ngọc thô bên trong bản thân mỗi người.',
                'content' => '
                    <p>Trong số các tác phẩm của Studio Ghibli, <strong>Whisper of the Heart (Mimi wo Sumaseba)</strong> là bộ phim thực tế và chạm đến trái tim những người trẻ đang chới với tìm hướng đi cho cuộc đời mình nhất.</p>
                    
                    <h3>Viên ngọc thô cần được mài giũa</h3>
                    <p>Cô bé Shizuku thích đọc sách phát hiện ra tất cả những cuốn sách cô mượn ở thư viện đều từng được mượn bởi một cái tên: Seiji Amasawa. Khi gặp gỡ, cô biết Seiji có một ước mơ cháy bỏng là sang Ý học làm đàn violin, trong khi cô vẫn chưa biết mình muốn làm gì trong tương lai. Sự quyết tâm của Seiji đã thôi thúc Shizuku thử sức viết cuốn tiểu thuyết đầu tay của mình.</p>
                    
                    <p>Phim gửi gắm thông điệp rằng mỗi chúng ta đều như một viên ngọc thô tự nhiên. Để tỏa sáng, ta phải trải qua quá trình mài giũa khó khăn, kiên trì và đầy thử thách.</p>
                ',
                'category_slug' => 'anime-reviews',
                'tags' => ['ghibli', 'chill', 'manga'],
                'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-04-12',
                'read_time' => '6 phút',
                'featured' => false,
                'author' => 'Hana Chan',
            ],
            [
                'title' => 'Tự tay làm một chiếc kẹp sách Sakura ép hoa khô tiêu bản',
                'slug' => 'tu-tay-lam-kep-sach-sakura-hoa-kho',
                'summary' => 'Hướng dẫn chi tiết quy trình ép hoa anh đào tươi và đổ nhựa epoxy tạo thành chiếc bookmark xinh xắn đồng hành cùng trang sách.',
                'content' => '
                    <p>Một buổi chiều cuối tuần ấm áp, thay vì cắm mặt vào màn hình máy tính, mình quyết định làm một món quà handmade nho nhỏ tặng bản thân: một chiếc kẹp sách (bookmark) ép hoa anh đào khô.</p>
                    
                    <h3>Chuẩn bị nguyên liệu</h3>
                    <ul>
                        <li>Một vài bông hoa đào rụng còn nguyên vẹn cánh.</li>
                        <li>Sách dày để ép hoa.</li>
                        <li>Khuôn bookmark silicone và nhựa Epoxy Resin trong suốt.</li>
                        <li>Bút nhũ vàng để viết chữ trang trí.</li>
                    </ul>
                    
                    <p>Sau 24 giờ chờ keo khô, mình đã có một chiếc kẹp sách lấp lánh như chứa đựng cả mùa xuân rực rỡ. Đọc sách giấy kèm một chiếc bookmark tự tay mình làm thực sự nâng tầm trải nghiệm thư giãn lắm luôn!</p>
                ',
                'category_slug' => 'cozy-life',
                'tags' => ['cozy', 'chill', 'drawing'],
                'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=800&q=80',
                'date' => '2026-03-30',
                'read_time' => '5 phút',
                'featured' => false,
                'author' => 'Hana Chan',
            ]
        ];

        foreach ($postsMock as $postData) {
            $catSlug = $postData['category_slug'];
            $tagsList = $postData['tags'];
            unset($postData['category_slug']);
            unset($postData['tags']);

            $category = $categoryModels[$catSlug] ?? $categoryModels['cozy-life'];
            $post = $category->posts()->create($postData);

            // Attach tags
            $attachIds = [];
            foreach ($tagsList as $tagSlug) {
                if (isset($tagModels[$tagSlug])) {
                    $attachIds[] = $tagModels[$tagSlug]->id;
                }
            }
            $post->tags()->attach($attachIds);

            // Create some mock comments for each post
            Comment::create([
                'post_id' => $post->id,
                'author' => 'Anya Forger',
                'email' => 'anya@wakuwaku.io',
                'avatar' => '🧸',
                'content' => 'Bài viết waku waku cực kỳ luôn chị Hana ơi! Anya rất thích ngắm Totoro béo tròn 🌸!',
                'approved' => true,
            ]);

            Comment::create([
                'post_id' => $post->id,
                'author' => 'Himmel The Hero',
                'email' => 'himmel@frieren.net',
                'avatar' => '⚔️',
                'content' => 'Cảm ơn Hana đã chia sẻ những góc nhỏ xinh xắn như thế này. Có chút giống với quang cảnh ở thị trấn hoa anh đào của chúng ta ngày xưa.',
                'approved' => true,
            ]);
        }

        // 5. Seed Website Settings
        $settings = [
            'site_name' => 'Hana Chan',
            'site_title' => "Hana Chan's Cozy Space",
            'site_description' => 'Góc nhỏ bình yên kể về đời sống, anime và lập trình của Hana.',
            'author_name' => 'Hana Chan',
            'mascot_image' => 'https://images.unsplash.com/photo-1578632767115-351597cf2477?auto=format&fit=crop&w=400&q=80',
            'linkedin_url' => 'https://www.linkedin.com/in/an-lê-văn-276a11293',
            'footer_credit' => 'Hana Chan & Antores',
            'home_sticky_note' => 'Chào mừng bạn đến với nhật ký nhỏ của mình! Chúc bạn một ngày ngập tràn niềm vui nha! ☕️',
            'home_featured_title' => "Hana's Cozy Corner",
            'home_featured_subtitle' => 'Nhật ký nhỏ của Hana Chan & Antores',
            'enable_comments' => '1',
            'diary_rings_count' => '5',
        ];

        foreach ($settings as $key => $value) {
            \App\Models\Setting::create([
                'key' => $key,
                'value' => $value,
            ]);
        }
    }
}
