<?php
require_once __DIR__ . '/../../app/Core/db.php';

$pdo = DB::getInstance();
$stmt = $pdo->query("SELECT setting_value FROM footer_settings WHERE setting_key = 'all_settings'");
$data = $stmt->fetchColumn();

if ($data) {
    $settings = json_decode($data, true);
    
    // Social Links
    $newSocials = [];
    if (!empty($settings['social_links']['fb'])) {
        $newSocials[] = ['name' => 'Facebook', 'url' => $settings['social_links']['fb'], 'icon' => 'fb', 'color' => 'bg-blue-600', 'sort' => 1];
    }
    if (!empty($settings['social_links']['yt'])) {
        $newSocials[] = ['name' => 'Youtube', 'url' => $settings['social_links']['yt'], 'icon' => 'yt', 'color' => 'bg-red-500', 'sort' => 2];
    }
    if (!empty($settings['social_links']['tt'])) {
        $newSocials[] = ['name' => 'TikTok', 'url' => $settings['social_links']['tt'], 'icon' => 'tt', 'color' => 'bg-slate-900', 'sort' => 3];
    }
    if (!empty($settings['social_links']['ig'])) {
        $newSocials[] = ['name' => 'Instagram', 'url' => $settings['social_links']['ig'], 'icon' => 'ig', 'color' => 'bg-gradient-to-tr from-yellow-400 via-pink-500 to-purple-600', 'sort' => 4];
    }
    if (empty($newSocials) && isset($settings['social_links'][0]['name'])) {
        // Already migrated
        $newSocials = $settings['social_links'];
    }

    // Payment Methods
    $newPayments = [];
    $pm = $settings['payment_methods'] ?? [];
    if (!isset($pm[0]['name'])) { // if not already migrated
        if (!isset($pm['visa']) || $pm['visa']) $newPayments[] = ['name' => 'VISA', 'color' => 'text-blue-900', 'sort' => 1];
        if (!isset($pm['master']) || $pm['master']) $newPayments[] = ['name' => 'MASTER', 'color' => 'text-red-600', 'sort' => 2];
        if (!isset($pm['jcb']) || $pm['jcb']) $newPayments[] = ['name' => 'JCB', 'color' => 'text-blue-500', 'sort' => 3];
        if (!isset($pm['vnpay']) || $pm['vnpay']) $newPayments[] = ['name' => 'VNPAY', 'color' => 'text-blue-700', 'sort' => 4];
        if (!isset($pm['momo']) || $pm['momo']) $newPayments[] = ['name' => 'MoMo', 'color' => 'text-pink-600', 'sort' => 5];
    } else {
        $newPayments = $pm;
    }

    // Shipping Partners
    $newShippings = [];
    $sp = $settings['shipping_partners'] ?? [];
    if (!isset($sp[0]['name'])) {
        if (!isset($sp['ghn']) || $sp['ghn']) $newShippings[] = ['name' => 'Giao Hàng Nhanh', 'color' => 'text-orange-600', 'sort' => 1];
        if (!isset($sp['ghtk']) || $sp['ghtk']) $newShippings[] = ['name' => 'GHTK', 'color' => 'text-green-600', 'sort' => 2];
        if (!isset($sp['viettel']) || $sp['viettel']) $newShippings[] = ['name' => 'Viettel Post', 'color' => 'text-red-600', 'sort' => 3];
    } else {
        $newShippings = $sp;
    }

    $settings['social_links'] = $newSocials;
    $settings['payment_methods'] = $newPayments;
    $settings['shipping_partners'] = $newShippings;

    $json = json_encode($settings, JSON_UNESCAPED_UNICODE);
    $stmt = $pdo->prepare("UPDATE footer_settings SET setting_value = ? WHERE setting_key = 'all_settings'");
    $stmt->execute([$json]);

    echo "Migration completed successfully!";
} else {
    echo "No data to migrate.";
}

