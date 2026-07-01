<?php
// ============================================================
// app/Models/AIChatbot.php — AIChatbot Model for RAG
// ============================================================

require_once __DIR__ . '/../Core/db.php';

class AIChatbot {
    /**
     * Lấy toàn bộ cấu hình AI dưới dạng mảng key => value
     */
    public static function getSettings(): array {
        $rows = DB::query("SELECT * FROM ai_settings");
        $settings = [];
        foreach ($rows as $r) {
            $settings[$r['key_name']] = $r['val_value'];
        }
        return $settings;
    }

    /**
     * Cập nhật một cấu hình
     */
    public static function updateSetting(string $key, string $value): bool {
        return DB::execute(
            "INSERT INTO ai_settings (key_name, val_value) VALUES (?, ?) 
             ON DUPLICATE KEY UPDATE val_value = ?",
            [$key, $value, $value]
        ) >= 0;
    }

    /**
     * Lấy toàn bộ danh sách tri thức (hỗ trợ phân trang/tìm kiếm nếu cần, ở đây lấy hết)
     */
    public static function getKnowledgeBase(): array {
        return DB::query("SELECT * FROM ai_knowledge_base ORDER BY id DESC");
    }

    /**
     * Lấy một tri thức theo ID
     */
    public static function getKnowledgeById(int $id): ?array {
        return DB::queryOne("SELECT * FROM ai_knowledge_base WHERE id = ?", [$id]);
    }

    /**
     * Thêm tài liệu tri thức mới
     */
    public static function addKnowledge(string $topic, string $content, int $isActive = 1): int {
        return DB::insert(
            "INSERT INTO ai_knowledge_base (topic, content, is_active) VALUES (?, ?, ?)",
            [$topic, $content, $isActive]
        );
    }

    /**
     * Cập nhật tài liệu tri thức
     */
    public static function updateKnowledge(int $id, string $topic, string $content, int $isActive): bool {
        return DB::execute(
            "UPDATE ai_knowledge_base SET topic = ?, content = ?, is_active = ? WHERE id = ?",
            [$topic, $content, $isActive, $id]
        ) >= 0;
    }

    /**
     * Xóa tài liệu tri thức
     */
    public static function deleteKnowledge(int $id): bool {
        return DB::execute("DELETE FROM ai_knowledge_base WHERE id = ?", [$id]) > 0;
    }

    /**
     * Thu thập Tri thức liên quan (RAG) dựa trên câu hỏi của khách hàng
     */
    public static function retrieveContext(string $query): string {
        // Danh sách từ dừng phổ biến trong tiếng Việt để tránh tìm kiếm nhiễu
        $stopWords = [
            'tôi', 'tớ', 'mình', 'chúng', 'bạn', 'anh', 'chị', 'em', 'quý', 'khách', 
            'muốn', 'cần', 'mua', 'xem', 'cho', 'xin', 'hỏi', 'có', 'không', 'là', 
            'cái', 'chiếc', 'mẫu', 'dòng', 'đt', 'điện', 'thoại', 'cửa', 'hàng', 'shop', 
            'v-tech', 'vtech', 'sản', 'phẩm', 'alo', 'chào', 'hello', 'với', 'nhé', 'nha', 'được', 'gì', 'bên', 'dưới', 'show', 'tìm', 'giúp'
        ];

        // Tách các từ khóa từ câu hỏi để tìm kiếm (bỏ các từ quá ngắn và từ dừng)
        $cleanQuery = preg_replace('/[^\p{L}\p{N}\s]/u', '', mb_strtolower($query));
        $rawWords = array_filter(explode(' ', $cleanQuery), function($w) {
            return mb_strlen($w) >= 2;
        });

        $words = [];
        foreach ($rawWords as $w) {
            if (!in_array($w, $stopWords)) {
                $words[] = $w;
            }
        }

        $prodResults = [];
        $kbResults = [];
        $newsResults = [];

        if (!empty($words)) {
            // Tạo câu lệnh tìm kiếm LIKE OR
            $kbLikes = [];
            $productLikes = [];
            $newsLikes = [];
            $params = [];

            foreach ($words as $w) {
                $kbLikes[] = "(topic LIKE ? OR content LIKE ?)";
                $productLikes[] = "(name LIKE ? OR description LIKE ? OR brand LIKE ?)";
                $newsLikes[] = "(title LIKE ? OR summary LIKE ? OR content LIKE ?)";
                
                $term = '%' . $w . '%';
                $params[] = $term; // Cho topic
                $params[] = $term; // Cho content
            }

            // 1. Tìm trong Kho Tri Thức (Policies/FAQ)
            $kbSql = "SELECT topic, content FROM ai_knowledge_base WHERE is_active = 1 AND (" . implode(" OR ", $kbLikes) . ") LIMIT 5";
            $kbResults = DB::query($kbSql, $params);

            // Chuẩn bị tham số cho Products
            $prodParams = [];
            foreach ($words as $w) {
                $term = '%' . $w . '%';
                $prodParams[] = $term; // name
                $prodParams[] = $term; // description
                $prodParams[] = $term; // brand
            }
            
            // 2. Tìm trong danh sách Sản phẩm (Tăng giới hạn lên 10 sản phẩm để AI có nhiều lựa chọn)
            $prodSql = "SELECT id, name, brand, price, description, stock, thumbnail, specs, colors, storage_options FROM products WHERE is_active = 1 AND (" . implode(" OR ", $productLikes) . ") LIMIT 10";
            $prodResults = DB::query($prodSql, $prodParams);

            // Chuẩn bị tham số cho News
            $newsParams = [];
            foreach ($words as $w) {
                $term = '%' . $w . '%';
                $newsParams[] = $term; // title
                $newsParams[] = $term; // summary
                $newsParams[] = $term; // content
            }
            
            // 3. Tìm trong Bài viết tin tức
            $newsSql = "SELECT title, summary FROM news WHERE status = 'published' AND (" . implode(" OR ", $newsLikes) . ") LIMIT 3";
            $newsResults = DB::query($newsSql, $newsParams);
        }

        // Bổ sung hoặc dự phòng: Nếu không có kết quả sản phẩm khớp hoặc tìm kiếm quá ít,
        // nạp thêm 8 sản phẩm nổi bật/bán chạy từ cửa hàng
        if (count($prodResults) < 3) {
            $featured = DB::query("SELECT id, name, brand, price, description, stock, thumbnail, specs, colors, storage_options FROM products WHERE is_active = 1 AND is_featured = 1 LIMIT 8");
            if (!empty($featured)) {
                // Hợp nhất kết quả, tránh trùng lặp
                $existingIds = array_column($prodResults, 'id');
                foreach ($featured as $f) {
                    if (!in_array($f['id'], $existingIds)) {
                        $prodResults[] = $f;
                    }
                }
            }
        }

        // Lắp ráp ngữ cảnh
        $context = "";

        if (!empty($kbResults)) {
            $context .= "--- THÔNG TIN CHÍNH SÁCH & HƯỚNG DẪN ---\n";
            foreach ($kbResults as $r) {
                $context .= "Chủ đề: " . $r['topic'] . "\nNội dung: " . $r['content'] . "\n\n";
            }
        }

        if (!empty($prodResults)) {
            $context .= "--- DANH SÁCH SẢN PHẨM CÓ TRÊN CỬA HÀNG V-TECH STORE ---\n";
            foreach ($prodResults as $p) {
                $priceStr = number_format($p['price'], 0, ',', '.') . ' VNĐ';
                $stockStatus = ($p['stock'] > 0) ? "Còn hàng (Tổng tồn kho: {$p['stock']})" : "Hết hàng";
                $descExcerpt = mb_substr(strip_tags($p['description']), 0, 150) . '...';
                
                // Giải mã thông số kỹ thuật (Specs)
                $specsStr = "";
                if (!empty($p['specs'])) {
                    $specsArr = @json_decode($p['specs'], true);
                    if (is_array($specsArr)) {
                        $specsStr .= "\nThông số kỹ thuật:";
                        foreach ($specsArr as $key => $val) {
                            $specsStr .= "\n  - {$key}: {$val}";
                        }
                    }
                }

                // Lấy các biến thể thực tế từ bảng product_variants
                $variants = DB::query("SELECT color_name, storage_name, stock, price_modifier FROM product_variants WHERE product_id = ?", [$p['id']]);
                $variantStr = "";
                if (!empty($variants)) {
                    $variantStr .= "\nCác phiên bản biến thể:";
                    foreach ($variants as $v) {
                        $mod = (float)$v['price_modifier'];
                        $modStr = ($mod >= 0) ? "+" . number_format($mod, 0, ',', '.') : number_format($mod, 0, ',', '.');
                        $variantStr .= "\n  - Màu " . ($v['color_name'] ?: 'Mặc định') . " / Dung lượng " . ($v['storage_name'] ?: 'Mặc định') . " | Giá chênh lệch: {$modStr} VNĐ | Số lượng tồn kho: " . $v['stock'];
                    }
                } else {
                    // Nếu không có trong bảng variants, thử đọc từ cột colors/storage_options JSON
                    $colorNames = [];
                    if (!empty($p['colors'])) {
                        $colorsArr = @json_decode($p['colors'], true);
                        if (is_array($colorsArr)) {
                            foreach ($colorsArr as $c) {
                                if (isset($c['name'])) $colorNames[] = $c['name'];
                            }
                        }
                    }
                    $storageNames = [];
                    if (!empty($p['storage_options'])) {
                        $storsArr = @json_decode($p['storage_options'], true);
                        if (is_array($storsArr)) {
                            foreach ($storsArr as $s) {
                                if (isset($s['name'])) $storageNames[] = $s['name'];
                            }
                        }
                    }
                    if (!empty($colorNames)) {
                        $variantStr .= "\nMàu sắc khả dụng: " . implode(', ', $colorNames);
                    }
                    if (!empty($storageNames)) {
                        $variantStr .= "\nDung lượng khả dụng: " . implode(', ', $storageNames);
                    }
                }

                $context .= "ID sản phẩm: " . $p['id'] . 
                            "\nTên sản phẩm: " . $p['name'] . 
                            "\nThương hiệu: " . $p['brand'] . 
                            "\nGiá gốc (bản cơ bản): " . $priceStr . 
                            "\nTrạng thái: " . $stockStatus . 
                            "\nĐường dẫn hình ảnh: " . $p['thumbnail'] . 
                            $specsStr . 
                            $variantStr . 
                            "\nMô tả sơ lược: " . $descExcerpt . "\n\n";
            }
        }

        if (!empty($newsResults)) {
            $context .= "--- TIN TỨC LIÊN QUAN ---\n";
            foreach ($newsResults as $n) {
                $context .= "Tiêu đề bài viết: " . $n['title'] . "\nTóm tắt: " . $n['summary'] . "\n\n";
            }
        }

        // Nếu context rỗng hoàn toàn, lấy thêm chính sách chung
        if (empty($context)) {
            $kbData = DB::query("SELECT topic, content FROM ai_knowledge_base WHERE is_active = 1 LIMIT 3");
            $context = "--- CHÍNH SÁCH CHUNG ---\n";
            foreach ($kbData as $k) {
                $context .= "Chủ đề: " . $k['topic'] . "\nNội dung: " . $k['content'] . "\n\n";
            }
        }

        return $context;
    }

    /**
     * Gọi Gemini API để sinh câu trả lời
     */
    public static function askGemini(string $message, string $context, array $settings): string {
        $apiKey = $settings['gemini_api_key'] ?? '';
        if (empty($apiKey)) {
            return "Xin lỗi, Hệ thống AI Chatbot chưa được cấu hình khóa API Key. Vui lòng liên hệ Admin.";
        }

        $systemInstruction = $settings['system_instruction'] ?? '';
        
        // Bổ sung hướng dẫn tạo liên kết sản phẩm bằng Markdown & Rich Card [PRODUCT:...]
        $systemInstruction .= "\nQUAN TRỌNG:
1. Khi đề cập đến bất kỳ sản phẩm nào có sẵn từ cửa hàng (trong CONTEXT), hãy luôn tạo liên kết Markdown dạng: [Tên sản phẩm](product.php?id=ID_SẢN_PHẨM).
2. Ngoài ra, hãy đính kèm một thẻ sản phẩm dạng đặc biệt ở cuối câu trả lời bằng định dạng sau:
[PRODUCT:id=ID_SẢN_PHẨM|name=TÊN_SẢN_PHẨM|price=GIÁ_BÁN|image=ĐƯỜNG_DẪN_ẢNH]
Trong đó:
- ID_SẢN_PHẨM: Nhập đúng ID sản phẩm từ context.
- TÊN_SẢN_PHẨM: Nhập đúng tên sản phẩm.
- GIÁ_BÁN: Định dạng giá (Ví dụ: 36.990.000 VNĐ).
- ĐƯỜNG_DẪN_ẢNH: Lấy nguyên văn trường 'Đường dẫn hình ảnh' từ dữ liệu khớp.
Ví dụ:
[PRODUCT:id=95|name=iPhone 17 Pro Max|price=36.990.000 VNĐ|image=assets/images/products/prod_iphone.jpg]
Hãy chắc chắn điền đúng giá trị và không thay đổi cấu trúc của thẻ đặc biệt này để hệ thống hiển thị ảnh và nút 'Mua ngay' cho khách hàng.";
        
        // Cấu hình URL endpoint cho Gemini 2.5 Flash
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

        // Build Payload
        $prompt = "CONTEXT (Dữ liệu huấn luyện về V-Tech Store):\n" . $context . "\n\nUSER QUESTION:\n" . $message;

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'systemInstruction' => [
                'parts' => [
                    ['text' => $systemInstruction]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.4,
                'maxOutputTokens' => 1000
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Tránh lỗi SSL trên localhost

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $httpCode !== 200) {
            // Log lỗi nếu cần thiết
            return "Dạ, hệ thống Trợ lý ảo của V-Tech hiện đang bận xử lý hoặc gặp sự cố kết nối. Quý khách vui lòng đợi giây lát hoặc yêu cầu gặp nhân viên trực để được hỗ trợ ngay ạ!";
        }

        $result = json_decode($response, true);
        $aiReply = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

        if (empty($aiReply)) {
            return "Dạ, tôi chưa tìm được câu trả lời phù hợp trong dữ liệu của V-Tech. Tôi sẽ chuyển tiếp tin nhắn này cho nhân viên hỗ trợ ngay ạ.";
        }

        return trim($aiReply);
    }
}
