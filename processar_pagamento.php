<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$username = 'freepay_live_E2Aer4BPQadqsU3bc5QWLhshHnQSQN6s'; 
$password = 'sk_live_nZOv7VEQpVtGIFJOdGAwZNJlgcS91d1U';

if (empty($username) || empty($password)) { echo json_encode(['success'=>false, 'message'=>'Credenciais FreePay incompletas']); exit; }

function gerarCpfValido() {
    $n = []; for ($i = 0; $i < 9; $i++) $n[$i] = rand(0, 9);
    $d1 = 0; for ($i = 0; $i < 9; $i++) $d1 += $n[$i] * (10 - $i);
    $r1 = $d1 % 11; $d1 = ($r1 < 2) ? 0 : 11 - $r1;
    $d2 = 0; for ($i = 0; $i < 9; $i++) $d2 += $n[$i] * (11 - $i);
    $d2 += $d1 * 2; $r2 = $d2 % 11; $d2 = ($r2 < 2) ? 0 : 11 - $r2;
    return implode('', $n) . $d1 . $d2;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { echo json_encode(['success'=>false, 'message'=>'Sem dados']); exit; }

$amount = (int)round(($input['amount'] ?? 0) * 100);
$cpfInput = preg_replace('/\D/', '', $input['cpf'] ?? '');
$isValidFormat = (strlen($cpfInput) == 11 && !preg_match('/^(\d)\1{10}$/', $cpfInput));
$cpf = $isValidFormat ? $cpfInput : gerarCpfValido();

$name = $input['customer']['name'] ?? 'Cliente';
$email = $input['customer']['email'] ?? 'cliente@email.com';
$phone = $input['customer']['phone'] ?? '11999999999';

$cleanItems = [];
$inputItems = $input['items'] ?? [];
if(!empty($inputItems)) {
    foreach($inputItems as $item) {
        $cleanItems[] = [
            'title' => substr($item['title'], 0, 250),
            'unit_price' => (int)round((float)$item['unit_price'] * 100),
            'quantity' => (int)$item['quantity'],
            'tangible' => false
        ];
    }
} else {
    $cleanItems[] = ['title' => 'Pedido', 'unit_price' => $amount, 'quantity' => 1, 'tangible' => false];
}

$url = 'https://api.freepaybrasil.com/v1/payment-transaction/create';
$auth = base64_encode("$username:$password");

$payload = [
    'amount' => $amount,
    'payment_method' => 'pix',
    'postback_url' => 'https://webhook.site/retorno', 
    'metadata' => ['origem' => 'checkout_v2'],
    'customer' => [
        'name' => $name, 'email' => $email, 'phone' => $phone,
        'document' => ['type' => 'cpf', 'number' => $cpf]
    ],
    'items' => $cleanItems
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Authorization: Basic ' . $auth]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$result = curl_exec($ch);
curl_close($ch);

$res = json_decode($result, true);

function findPix($arr) {
    if (!is_array($arr)) return null;
    if (isset($arr['payment_method']['qr_code']['emv'])) return $arr['payment_method']['qr_code']['emv'];
    if (isset($arr['data']['payment_method']['qr_code']['emv'])) return $arr['data']['payment_method']['qr_code']['emv'];
    foreach ($arr as $k => $v) {
        if (is_string($v) && strpos($v, '000201') === 0) return $v;
        if (is_array($v)) { $f = findPix($v); if ($f) return $f; }
    }
    return null;
}
$pixCode = findPix($res);

if ($pixCode) {
    $qrImage = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($pixCode);
    if (isset($res['payment_method']['qr_code']['url'])) $qrImage = $res['payment_method']['qr_code']['url'];
    
        // TIKTOK EVENTS API
        $ttToken = '6178956030a1945ccf138baf2333019637da42b1';
        $ttPixel = 'D4N38C3C77UA1JCQ3NC0';
        if(isset($pixCode)) { 
            $ttEventId = uniqid('tt_');
            $hashEmail = hash("sha256", strtolower(trim($email)));
            $hashPhone = hash("sha256", preg_replace('/\D/', '', $phone));
            $ttData = [ "pixel_code" => $ttPixel, "event" => "CompletePayment", "event_id" => $ttEventId, "timestamp" => date("c"), "context" => [ "page" => ["url" => "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']], "user" => [ "email" => $hashEmail, "phone" => $hashPhone, "client_ip" => $_SERVER['REMOTE_ADDR'], "user_agent" => $_SERVER['HTTP_USER_AGENT'] ] ], "properties" => [ "value" => $amount / 100, "currency" => "BRL", "contents" => [ ["content_id" => "sku_1", "content_type" => "product", "quantity" => 1] ] ] ];
            $chTT = curl_init("https://business-api.tiktok.com/open_api/v1.3/pixel/track/");
            curl_setopt($chTT, CURLOPT_POST, 1);
            curl_setopt($chTT, CURLOPT_POSTFIELDS, json_encode($ttData));
            curl_setopt($chTT, CURLOPT_HTTPHEADER, ["Access-Token: " . $ttToken, "Content-Type: application/json"]);
            curl_setopt($chTT, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($chTT, CURLOPT_TIMEOUT, 2);
            curl_exec($chTT);
            curl_close($chTT);
        }
        
 echo json_encode(['success'=>true, 'pix_code'=>$pixCode, 'qr_image'=>$qrImage]);
} else {
    $debugStr = json_encode($res);
    if(strlen($debugStr) > 500) $debugStr = substr($debugStr, 0, 500) . '...';
    echo json_encode(['success'=>false, 'message'=>'Pagamento criado, mas código Pix não encontrado.', 'debug_msg'=> $debugStr]);
}
?>