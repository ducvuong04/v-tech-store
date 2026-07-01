<?php
// ============================================================
// public/api/ai_processor.php — AI Chatbot Message Processor
// ============================================================

require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/AIChatbot.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$user = currentUser();
if (!$user) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$customerId = $user['id'];
$customerName = trim($user['first_name'] . ' ' . $user['last_name']);

// Lấy cấu hình AI
$settings = AIChatbot::getSettings();
$aiStatus = $settings['ai_status'] ?? 'off';

if ($aiStatus === 'off') {
    jsonResponse(['success' => false, 'message' => 'AI Chatbot đang tắt']);
}

// Lấy tin nhắn cuối cùng của khách hàng
$lastUserMsg = DB::queryOne(
    "SELECT * FROM chat_messages 
     WHERE (sender_id = ? AND is_admin_reply = 0) 
     ORDER BY id DESC LIMIT 1",
    [$customerId]
);

if (!$lastUserMsg) {
    jsonResponse(['success' => false, 'message' => 'Không tìm thấy tin nhắn của khách hàng']);
}

// Kiểm tra xem đã có tin nhắn phản hồi nào sau tin nhắn này chưa (cả Admin lẫn AI)
$replyExists = DB::queryOne(
    "SELECT 1 FROM chat_messages 
     WHERE (receiver_id = ? AND is_admin_reply IN (1, 2)) AND id > ?",
    [$customerId, $lastUserMsg['id']]
);

if ($replyExists) {
    // Đã có phản hồi rồi, không trả lời lại nữa để tránh lặp
    jsonResponse(['success' => true, 'message' => 'Đã có phản hồi cho tin nhắn này', 'data' => null]);
}

$messageText = trim($lastUserMsg['message']);

// 1. Kiểm tra từ khóa yêu cầu gặp người thật
$transferKeywords = [
    'gặp nhân viên', 'gặp tư vấn viên', 'gặp admin', 'nói chuyện với người', 
    'nhân viên trực', 'human agent', 'talk to human', 'chuyển sang người',
    'gặp người thật', 'chat với người thật'
];
$needsHuman = false;
$lowerMessage = mb_strtolower($messageText);
foreach ($transferKeywords as $kw) {
    if (mb_strpos($lowerMessage, $kw) !== false) {
        $needsHuman = true;
        break;
    }
}

// Lấy thông tin chat_needs_human của khách hàng từ DB
$customerDb = DB::queryOne("SELECT chat_needs_human FROM users WHERE id = ?", [$customerId]);
$dbNeedsHuman = ($customerDb['chat_needs_human'] ?? 0) == 1;

if ($dbNeedsHuman) {
    $needsHuman = true;
}

// 2. Kiểm tra số lần AI trả lời liên tiếp trong phiên chat hiện tại
if (!$needsHuman) {
    // Lấy tối đa 20 tin nhắn gần nhất để phân tích phiên chat
    $recentMessages = DB::query(
        "SELECT is_admin_reply, message, created_at FROM chat_messages 
         WHERE (sender_id = ? AND is_admin_reply = 0) OR (receiver_id = ? AND is_admin_reply IN (1, 2)) 
         ORDER BY id DESC LIMIT 20",
        [$customerId, $customerId]
    );
    
    // Lọc các tin nhắn thuộc phiên chat hiện tại
    $sessionMessages = [];
    $lastTime = null;
    foreach ($recentMessages as $m) {
        $msgTime = strtotime($m['created_at']);
        
        // 1. Nếu khoảng cách giữa 2 tin nhắn kế tiếp > 15 phút (900s), coi như thuộc phiên cũ hơn
        if ($lastTime !== null && ($lastTime - $msgTime) > 900) {
            break;
        }
        
        // 2. Nếu đã có Admin thật trả lời (is_admin_reply = 1), dừng đếm phiên tự động của AI tại đây
        if ($m['is_admin_reply'] == 1) {
            break;
        }
        
        // 3. Nếu gặp tin nhắn thông báo chuyển tiếp và trạng thái hiện tại đã được giải quyết
        if (mb_strpos($m['message'], "Trợ lý ảo đã ghi nhận yêu cầu cần gặp nhân viên hỗ trợ") !== false && !$dbNeedsHuman) {
            break;
        }
        
        $sessionMessages[] = $m;
        $lastTime = $msgTime;
    }
    
    // Đếm số câu trả lời hợp lệ của AI trong phiên này (loại trừ các thông báo lỗi kết nối)
    $aiRepliesCount = 0;
    foreach ($sessionMessages as $m) {
        if ($m['is_admin_reply'] == 2) {
            $isErrorMsg = mb_strpos($m['message'], "bận xử lý hoặc gặp sự cố kết nối") !== false;
            if (!$isErrorMsg) {
                $aiRepliesCount++;
            }
        }
    }
    
    // Chỉ tự động chuyển tiếp nếu AI đã trả lời liên tục từ 8 lần trở lên trong phiên chat mà không được admin hỗ trợ
    if ($aiRepliesCount >= 8) {
        $needsHuman = true;
    }
}

if ($needsHuman) {
    // Đánh dấu cờ cần trợ giúp trong DB
    DB::execute("UPDATE users SET chat_needs_human = 1 WHERE id = ?", [$customerId]);
    
    $transferMsg = "Dạ, Trợ lý ảo đã ghi nhận yêu cầu cần gặp nhân viên hỗ trợ của bạn. Yêu cầu đã được gửi khẩn cấp đến các tư vấn viên, nhân viên sẽ liên hệ lại với bạn ngay lập tức! Bạn cứ để lại câu hỏi tại đây nhé.";
    
    // Lưu tin nhắn chuyển tiếp này như là phản hồi của AI
    $newMsgId = DB::insert(
        "INSERT INTO chat_messages (sender_id, receiver_id, message, is_admin_reply) VALUES (?, ?, ?, 2)",
        [0, $customerId, $transferMsg]
    );
    
    jsonResponse([
        'success' => true,
        'data' => [
            'id' => $newMsgId,
            'message' => htmlspecialchars($transferMsg),
            'sender_id' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'is_admin_reply' => 2
        ]
    ]);
}

// 3. Thực hiện RAG (Retrieval-Augmented Generation) để lấy Context
$context = AIChatbot::retrieveContext($messageText);

// Bổ sung thông tin khách hàng vào Context để cá nhân hóa
$context .= "\n--- THÔNG TIN KHÁCH HÀNG (CÁ NHÂN HÓA) ---\n";
$context .= "Tên khách hàng: " . $customerName . "\n";
$context .= "Email khách hàng: " . $user['email'] . "\n";

// Gọi Gemini API
$aiReply = AIChatbot::askGemini($messageText, $context, $settings);

try {
    // Lưu phản hồi của AI vào DB (sender_id = 0, is_admin_reply = 2)
    $newMsgId = DB::insert(
        "INSERT INTO chat_messages (sender_id, receiver_id, message, is_admin_reply) VALUES (?, ?, ?, 2)",
        [0, $customerId, $aiReply]
    );

    jsonResponse([
        'success' => true,
        'data' => [
            'id' => $newMsgId,
            'message' => htmlspecialchars($aiReply),
            'sender_id' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'is_admin_reply' => 2
        ]
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Lỗi lưu tin nhắn AI: ' . $e->getMessage()], 500);
}
