<?php
date_default_timezone_set('America/Sao_Paulo');
$meses = ['Jan' => 'jan', 'Feb' => 'fev', 'Mar' => 'mar', 'Apr' => 'abr', 'May' => 'mai', 'Jun' => 'jun', 'Jul' => 'jul', 'Aug' => 'ago', 'Sep' => 'set', 'Oct' => 'out', 'Nov' => 'nov', 'Dec' => 'dez'];
$dataInicio = strtotime('+4 days');
$dataFim = strtotime('+11 days');
$prazoEntrega = date('j', $dataInicio) . " de " . $meses[date('M', $dataInicio)] . " - " . date('j', $dataFim) . " de " . $meses[date('M', $dataFim)];

$itemsData = null;
if (isset($_GET['items_data'])) {
    $decoded = json_decode(urldecode($_GET['items_data']), true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) $itemsData = $decoded;
}
if (!$itemsData) {
    $itemsData = [[
        'title' => isset($_GET['produto']) ? htmlspecialchars($_GET['produto']) : 'Produto',
        'price' => isset($_GET['preco']) ? $_GET['preco'] : '146,17',
        'image' => isset($_GET['imagem']) ? $_GET['imagem'] : 'https://placehold.co/200x200',
        'qty' => isset($_GET['quantidade']) ? (int)$_GET['quantidade'] : 1,
        'variant' => 'Padrão'
    ]];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Checkout Seguro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { fontFamily: { sans: ['Inter', 'sans-serif'] }, extend: { colors: { tiktok: '#fe2c55', textDark: '#161823', greenTrust: '#00c0a8', bgGray: '#f1f1f2', inputGray: '#f8f8f8', borderLight: '#e5e7eb' } } } }
    </script>
    <style>
        body { background-color: #f1f1f2; -webkit-tap-highlight-color: transparent; }
        .hidden-screen { display: none !important; }
        .loader { border: 3px solid #f3f3f3; border-radius: 50%; border-top: 3px solid #fe2c55; width: 20px; height: 20px; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .rainbow-line { height: 3px; width: 100%; background: repeating-linear-gradient(90deg, #ff0050 0, #ff0050 12px, transparent 12px, transparent 16px, #25f4ee 16px, #25f4ee 28px, transparent 28px, transparent 32px); }
        .radio-pix { appearance: none; width: 20px; height: 20px; border: 2px solid #ddd; border-radius: 50%; outline: none; position: relative; }
        .radio-pix:checked { border-color: #fe2c55; }
        .radio-pix:checked::after { content: ''; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 10px; height: 10px; background: #fe2c55; border-radius: 50%; }
        .qty-box { border: 1px solid #e6e6e6; border-radius: 4px; display: flex; align-items: center; background: white; height: 32px; }
        .qty-btn { width: 32px; height: 100%; display: flex; align-items: center; justify-content: center; color: #161823; font-size: 18px; cursor: pointer; }
        .qty-val { padding: 0 12px; font-size: 14px; font-weight: 500; border-left: 1px solid #e6e6e6; border-right: 1px solid #e6e6e6; height: 100%; display: flex; align-items: center; }
        .addr-input { width: 100%; padding: 14px 0; border-bottom: 1px solid #e5e7eb; background: transparent; font-size: 15px; outline: none; color: #161823; border: none; }
        .addr-input::placeholder { color: #b0b0b4; font-weight: 400; }
        .addr-input:focus { border-bottom-color: #161823; }
        select.addr-input { -webkit-appearance: none; -moz-appearance: none; appearance: none; background-color: transparent; }
        .addr-section-title { font-size: 13px; color: #757575; margin-top: 20px; margin-bottom: 8px; font-weight: 400; }
        .addr-input-group { background: transparent; border-bottom: 1px solid #e5e7eb; margin-bottom: 0; }
        .field-control-wrapper { position: absolute; opacity: 0; z-index: -100; left: -9999px; }
        
        @keyframes fadeInScale { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        .animate-pop { animation: fadeInScale 0.2s cubic-bezier(0.16, 1, 0.3, 1); }
        
        /* Checkmark Animation */
        .checkmark-circle { width: 50px; height: 50px; border-radius: 50%; display: block; stroke-width: 2; stroke: #fff; stroke-miterlimit: 10; margin: 10% auto; box-shadow: inset 0px 0px 0px #00c0a8; animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both; background: #00c0a8; display:flex; align-items:center; justify-content:center;}
        .checkmark-check { transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48; animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards; }
        @keyframes stroke { 100% { stroke-dashoffset: 0; } }
        @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
    </style>

<script>
!function (w, d, t) {
  w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(
var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js",o=n&&n.partner;ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=document.createElement("script")
;n.type="text/javascript",n.async=!0,n.src=r+"?sdkid="+e+"&lib="+t;e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};

  ttq.load('D4N38C3C77UA1JCQ3NC0');
  ttq.page();
}(window, document, 'ttq');
</script>

</head>
<body class="pb-40">
    <div class="field-control-wrapper">
        <label for="website-control">Website</label>
        <input type="text" id="website-control" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div id="screen-checkout">
        <header class="bg-white sticky top-0 z-40 border-b border-gray-200">
            <div class="flex items-center justify-between px-4 h-14">
                <button onclick="history.back()" class="p-1 -ml-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                <div class="flex flex-col items-center"><span class="font-bold text-[16px]">Resumo do pedido</span><div class="flex items-center gap-1 text-[11px] text-greenTrust"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>Seus dados estão seguros conosco</div></div><div class="w-6"></div>
            </div>
        </header>
        <div class="bg-white mt-2">
            <div id="btn-add-address-container" class="border-b border-gray-100">
                <button onclick="openAddressScreen()" class="w-full px-4 py-4 flex items-center justify-between bg-white active:bg-gray-50"><span class="text-[14px] flex items-center gap-2 font-medium text-textDark"><span class="text-[18px] font-light text-[#fe2c55]">+</span>Adicionar endereço de entrega</span><svg class="text-gray-400" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></button>
            </div>
            <div id="address-display-container" class="hidden pt-3 pb-4 px-4 cursor-pointer border-b border-gray-100 hover:bg-gray-50" onclick="openAddressScreen()">
                <div class="flex items-start gap-2 text-[13px]"><div class="mt-0.5 text-textDark"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div><div class="flex-1"><div class="font-bold text-textDark flex gap-2 items-center"><span id="disp-name">Nome</span>, <span class="text-gray-500 font-normal" id="disp-phone">Tel</span></div><div class="text-textDark leading-snug mt-1" id="disp-full">Endereço completo</div></div><svg class="text-gray-400 mt-1" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></div><div class="bg-[#f2f2f2] rounded-md p-3 mt-3 text-[13px] text-gray-600">Verifique seu endereço antes de fazer o pedido</div>
            </div>
        </div>
        <div class="bg-white"><div id="btn-add-cpf-container"><button onclick="toggleCPFForm()" class="w-full px-4 py-4 flex items-center justify-between bg-white active:bg-gray-50"><span class="text-[14px] flex items-center gap-2 font-medium text-textDark"><span class="text-[18px] font-light text-[#fe2c55]">+</span>Adicionar CPF (opcional)</span><svg class="text-gray-400" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></button></div><div id="cpf-form-container" class="hidden px-4 pb-4"><label class="text-xs text-gray-500 mb-1 block">CPF:</label><input type="text" id="chk-cpf" class="w-full border border-gray-300 rounded p-2 text-sm bg-white outline-none focus:border-black" placeholder="000.000.000-00" oninput="maskCPF(this)"></div></div>
        <div class="rainbow-line mt-2"></div>
        <div class="bg-white px-4 py-3 flex justify-between items-center border-b border-gray-100"><div class="flex items-center gap-2"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fe2c55" stroke-width="2"><path d="M19 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z"/><path d="M9 12l2 2 4-4"/></svg><span class="font-bold text-[14px] text-textDark">Desconto do TikTok Shop</span></div><div class="flex items-center gap-2"><div class="flex flex-col items-end"><span class="bg-cyan-50 text-cyan-500 text-[10px] font-bold px-1.5 py-0.5 rounded">- R$ 40,00</span><span class="bg-[#fff2f5] text-[#fe2c55] text-[10px] font-bold px-1.5 py-0.5 rounded mt-1">- R$ 35,00</span></div><svg class="text-gray-400" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></div></div>
        <div id="products-list" class="bg-white border-t border-gray-100"></div>
        <div class="bg-white mt-2 p-4"><h3 class="font-bold text-[15px] mb-4 text-textDark">Resumo do pedido</h3><div class="flex justify-between text-[14px] mb-2"><span class="text-textDark font-medium flex items-center gap-1">Subtotal do produto <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 15l-6-6-6 6"/></svg></span><span class="text-textDark font-medium">R$ <span id="summary-subtotal">0,00</span></span></div><div class="pl-0 mb-4 space-y-2"><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Preço original</span><span>R$ <span id="summary-original">0,00</span></span></div><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Desconto no produto</span><span class="text-[#fe2c55]">- R$ <span id="summary-disc-prod">0,00</span></span></div><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Cupons de vendedor</span><span class="text-[#fe2c55]">- R$ 17,50</span></div><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Cupons do TikTok Shop</span><span class="text-[#fe2c55]">- R$ 17,50</span></div></div><div class="flex justify-between text-[14px] mb-2"><span class="text-textDark font-medium flex items-center gap-1">Subtotal do envio <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 15l-6-6-6 6"/></svg></span><span class="text-textDark font-medium">R$ <span id="summary-shipping-subtotal">30,30</span></span></div><div class="pl-0 mb-6 space-y-2"><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Taxa de envio</span><span>R$ <span id="summary-shipping-fee">70,30</span></span></div><div class="flex justify-between text-[13px] text-gray-500"><span class="ml-4">Desconto de envio</span><span class="text-[#fe2c55]">- R$ 40,00</span></div></div><div class="flex justify-between items-start mb-1"><span class="font-bold text-[16px] text-textDark">Total</span><div class="text-right"><span class="font-bold text-[16px] text-textDark">R$ <span id="summary-total">0,00</span></span><p class="text-[11px] text-gray-400 mt-0.5">Impostos inclusos</p></div></div></div>
        <div class="h-2 bg-bgGray"></div>
        <div class="bg-white p-4"><h3 class="font-bold text-[14px] mb-3 text-textDark">Forma de pagamento</h3><div class="flex justify-between items-center py-2"><div class="flex items-center gap-2"><div class="w-5 h-5 flex items-center justify-center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="#32BCAD" fill-opacity="0.2"/><path d="M8 12L10.5 14.5L16 9" stroke="#32BCAD" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div><span class="text-[14px] font-medium text-textDark">Pix</span></div><input type="radio" checked class="radio-pix"></div></div>
        <div class="bg-[#fff2f5] p-3 flex items-center gap-2 mt-2 mb-4 border-t border-b border-[#ffd6de]"><div class="text-[#fe2c55]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></div><span class="text-[#fe2c55] text-[12px] font-medium">Você está economizando R$ <span id="total-savings">0,00</span> nesse pedido.</span></div>
        <div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 p-4 pb-8 z-40"><div class="flex justify-between items-center mb-3"><span class="text-[14px] font-bold text-textDark">Total (<span id="items-count">1</span> itens)</span><span class="text-[#fe2c55] font-bold text-[16px]">R$ <span id="footer-total">0,00</span></span></div><button onclick="processPayment()" id="btn-pay" class="w-full bg-[#fe2c55] text-white font-bold py-3 rounded-[4px] flex flex-col items-center justify-center h-12 active:opacity-90 transition-all shadow-sm"><span class="text-[16px]">Fazer pedido</span><span class="text-[10px] font-normal opacity-90">Oferta Relâmpago termina em <span id="countdown">00:53:03</span></span></button></div>
    </div>
    
    <div id="modal-req-addr" class="hidden-screen fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 animate-pop">
        <div class="bg-white w-full max-w-[320px] rounded-2xl p-6 text-center shadow-xl relative">
            <div class="w-16 h-16 bg-[#fe2c55]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fe2c55" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <h3 class="text-[18px] font-bold text-textDark mb-2">Endereço necessário</h3>
            <p class="text-[14px] text-gray-500 mb-6 leading-relaxed">Por favor preencha o endereço para finalizar sua compra.</p>
            <button onclick="closeReqAddr()" class="w-full bg-[#fe2c55] text-white font-bold py-3.5 rounded-xl text-[16px] shadow-sm active:scale-95 transition-transform">Preencher agora</button>
        </div>
    </div>

    <div id="modal-tracking-warning" class="hidden-screen fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 animate-pop">
        <div class="bg-white w-full max-w-[320px] rounded-2xl p-6 text-center shadow-xl relative">
            <div class="w-16 h-16 bg-[#fe2c55]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fe2c55" stroke-width="2.5"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            </div>
            <h3 class="text-[18px] font-bold text-textDark mb-2">Pedido em espera</h3>
            <p class="text-[14px] text-gray-500 mb-6 leading-relaxed">Por favor finalize o pagamento para receber seu código de rastreio.</p>
            <button onclick="closeTrackingModal()" class="w-full bg-white border border-gray-200 text-textDark font-bold py-3.5 rounded-xl text-[16px] shadow-sm active:scale-95 transition-transform">Fechar</button>
        </div>
    </div>
    
    <div id="modal-upsell-redirect" class="hidden-screen fixed inset-0 z-[100] flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 animate-pop">
        <div class="bg-white w-full max-w-[320px] rounded-2xl p-6 text-center shadow-xl relative">
            <div id="upsell-status-icon">
                <div class="loader mx-auto" style="width:40px; height:40px; border-width:4px;"></div>
            </div>
            <h3 id="upsell-status-title" class="text-[18px] font-bold text-textDark mb-2 mt-4">Verificando pagamento...</h3>
            <p id="upsell-status-desc" class="text-[14px] text-gray-500 mb-6 leading-relaxed">Aguarde enquanto confirmamos sua transação no banco.</p>
        </div>
    </div>

    <div id="screen-address-overlay" class="hidden-screen fixed inset-0 z-50 bg-white overflow-y-auto animate-fade-in">
        <header class="bg-white px-4 py-4 flex items-center justify-between sticky top-0 z-10"><button onclick="closeAddressScreen()" class="p-2 -ml-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg></button><h1 class="font-bold text-[17px] text-textDark">Adicionar o novo endereço</h1><div class="w-8"></div></header>
        <form id="full-address-form" onsubmit="saveAddressOverlay(event)" class="px-4 pb-32 pt-2">
            <p class="addr-section-title">Informações de contato</p>
            <div class="addr-input-group"><input type="text" name="name" id="ov-name" placeholder="Nome e sobrenome" class="addr-input" required></div>
            <div class="flex items-center border-b border-gray-200"><span class="text-[15px] text-gray-900 mr-3 py-3 min-w-[60px]">BR +55</span><div class="h-6 w-[1px] bg-gray-200 mx-2"></div><input type="tel" name="phone" id="ov-phone" placeholder="Número de telefone" class="w-full py-3 bg-transparent text-[15px] outline-none" required></div>
            <div class="addr-input-group"><input type="email" name="email" id="ov-email" placeholder="E-mail" class="addr-input"></div>
            <p class="addr-section-title">Informações de endereço</p>
            <div class="addr-input-group"><input type="text" name="zip" id="ov-zip" placeholder="CEP/Código postal" class="addr-input" required onblur="fetchCep(this.value)"></div>
            <div class="flex gap-4 border-b border-gray-200"><div class="w-1/3 py-1 relative"><select name="state" id="ov-state" class="w-full bg-transparent text-[15px] outline-none appearance-none text-gray-700 h-full py-3" required><option value="" disabled selected>Estado/UF</option><option value="SP">SP</option><option value="RJ">RJ</option><option value="MG">MG</option><option value="RS">RS</option><option value="PR">PR</option><option value="BA">BA</option><option value="SC">SC</option><option value="GO">GO</option><option value="PE">PE</option><option value="CE">CE</option><option value="PA">PA</option><option value="MT">MT</option><option value="MA">MA</option><option value="ES">ES</option><option value="PB">PB</option><option value="AM">AM</option><option value="RN">RN</option><option value="AL">AL</option><option value="PI">PI</option><option value="MS">MS</option><option value="DF">DF</option><option value="SE">SE</option><option value="RO">RO</option><option value="TO">TO</option><option value="AC">AC</option><option value="AP">AP</option><option value="RR">RR</option></select><svg class="absolute right-0 top-4 w-4 h-4 text-gray-400 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg></div><div class="w-2/3 py-1"><input type="text" name="city" id="ov-city" placeholder="Cidade" class="w-full bg-transparent text-[15px] outline-none h-full py-3" required></div></div>
            <div class="addr-input-group"><input type="text" name="neighborhood" id="ov-neighborhood" placeholder="Bairro/Distrito" class="addr-input" required></div>
            <div class="addr-input-group"><input type="text" name="street" id="ov-street" placeholder="Endereço" class="addr-input" required></div>
            <div class="addr-input-group"><input type="text" name="number" id="ov-number" placeholder="Nº da residência. Use &quot;s/n&quot; se nenhum" class="addr-input" required></div>
            <div class="addr-input-group"><input type="text" name="complement" id="ov-complement" placeholder="Apartamento, bloco, unidade etc. (opcional)" class="addr-input"></div>
            <div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 p-4 pb-8 z-50"><p class="text-[11px] text-gray-500 text-center mb-3 leading-tight">Leia a <span class="font-bold">Política de privacidade do TikTok</span> para saber mais sobre como usamos suas informações pessoais.</p><button type="submit" class="w-full bg-[#fe2c55] text-white font-bold py-3 rounded-md text-[16px] shadow-sm active:bg-[#e0244a]">Salvar</button></div>
        </form>
    </div>
    <div id="screen-pix" class="hidden-screen min-h-screen bg-bgGray">
        <div class="bg-gradient-to-b from-[#e0f7fa] to-[#f1f1f2] pb-6"><header class="flex items-center px-4 py-4"><button onclick="window.location.reload()" class="p-1"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg></button><h1 class="flex-1 text-center font-bold text-lg pr-6">Código do pagamento</h1></header><div class="px-6 mt-2 flex justify-between items-start"><div><p class="font-bold text-[18px]">Aguardando o pagamento</p><p class="font-bold text-[26px] mt-1 text-textDark">R$ <span id="pix-value">0,00</span></p><div class="flex items-center gap-2 mt-2 text-sm text-gray-600"><span>Vence em</span><span class="bg-[#fe2c55] text-white font-bold px-2 py-0.5 rounded text-xs flex items-center gap-1"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg><span id="pix-countdown">23:59:47</span></span></div></div><div class="bg-orange-400 rounded-full p-2 shadow-md text-white"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div></div></div>
        <div class="mx-4 -mt-4 bg-white rounded-xl shadow-sm p-5"><div class="flex items-center gap-2 mb-4"><div class="w-6 h-6 bg-greenTrust rounded-full flex items-center justify-center text-white"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/></svg></div><span class="font-bold text-lg">Pix</span></div><div class="bg-gray-100 rounded-lg p-3 mb-4 overflow-hidden flex flex-col items-center"><img id="pix-qr-img" style="width:180px; height:180px; display:none;" class="mb-2 mix-blend-multiply"><p class="text-xs font-mono text-gray-600 break-all line-clamp-3 text-center" id="pix-code-text">Gerando...</p><textarea id="pix-code-raw" class="hidden"></textarea></div><button onclick="copyPixCode()" id="btn-copy" class="w-full bg-[#fe2c55] text-white font-bold py-3 rounded-lg flex items-center justify-center gap-2">Copiar código Pix</button></div>
        <div class="px-6 mt-6"><p class="text-xs text-gray-500 mb-2">Após o pagamento, seu pedido será processado imediatamente.</p><button onclick="showTrackingModal()" class="w-full bg-white border border-gray-300 text-textDark font-bold py-3 rounded-lg text-sm">Ver pedido</button></div>
    </div>
    <script>
        const initialItems = <?php echo json_encode($itemsData); ?>;
        const deadlineText = "<?php echo $prazoEntrega; ?>";
        // VARIÁVEIS INJETADAS PELO SCRIPT.JS
        const upsellUrl = "";
        const upsellDelay = parseInt("15") || 15;

        let currentTotalValue = 0;
        let pageLoadTime = Date.now();
        const MIN_TIME_TO_INTERACT = 2500;
        let isRedirectScheduled = false;

        let cartItems = initialItems.map(item => { let p = parseFloat(String(item.price).replace('R$', '').replace('.', '').replace(',', '.')); if(isNaN(p)) p = 0; const shippingCost = 0; return { ...item, priceVal: p, qty: parseInt(item.qty) || 1, itemShipping: shippingCost }; });
        function renderProducts() {
            const container = document.getElementById('products-list'); 
            if(!container) return; 
            container.innerHTML = '';
            cartItems.forEach((item, index) => {
                const originalPrice = item.priceVal * 3.1; const discountPct = Math.round(((originalPrice - item.priceVal) / originalPrice) * 100); 
                const storeName = item.storeName || 'MonnaFit'; 
                const originalShipping = item.itemShipping + 15.00;
                const html = `<div class="p-4 border-b border-gray-100 last:border-0"><div class="flex justify-between items-center mb-3"><span class="font-bold text-[14px] text-textDark">${storeName}</span><span class="text-[12px] text-gray-500">Adicionar nota ></span></div><div class="flex gap-3"><img src="${item.image}" class="w-20 h-20 object-cover rounded-sm bg-gray-100"><div class="flex-1"><p class="text-[13px] leading-snug line-clamp-2 text-textDark">${item.title}</p><p class="text-[12px] text-gray-500 mt-1">${item.variant || 'Padrão'}</p><div class="flex items-center gap-1 mt-1 mb-2"><svg width="10" height="10" viewBox="0 0 24 24" fill="#fbbf24"><circle cx="12" cy="12" r="10"/></svg><span class="text-[10px] text-gray-500">Devolução gratuita</span></div><div class="flex justify-between items-end"><div><p class="text-[#fe2c55] font-bold text-[15px]">R$ ${formatMoney(item.priceVal)}</p><p class="text-[10px] text-gray-400 line-through">R$ ${formatMoney(originalPrice)} -${discountPct}%</p></div><div class="qty-box"><button onclick="changeQty(${index}, -1)" class="qty-btn text-gray-400">-</button><span class="qty-val">${item.qty}</span><button onclick="changeQty(${index}, 1)" class="qty-btn">+</button></div></div></div></div><div class="mt-3 flex justify-between items-center text-[13px]"><div><p class="font-medium text-textDark">Receba até ${deadlineText}</p><p class="text-gray-500 text-[11px]">Envio padrão</p></div><div class="text-right"><p class="font-medium text-textDark">R$ ${formatMoney(item.itemShipping)} <span class="text-gray-400 line-through text-[11px]">R$ ${formatMoney(originalShipping)}</span></p></div></div></div>`;
                container.innerHTML += html;
            });
            updateSummary();
        }
        function changeQty(index, change) { const newQty = cartItems[index].qty + change; if (newQty > 0) { cartItems[index].qty = newQty; renderProducts(); } }
        function updateSummary() {
            let itemsSubtotal = 0; let originalTotal = 0; let totalItemsCount = 0; let shippingSubtotal = 0;
            cartItems.forEach(item => { itemsSubtotal += (item.priceVal * item.qty); originalTotal += ((item.priceVal * 3.1) * item.qty); shippingSubtotal += (item.itemShipping * item.qty); totalItemsCount += item.qty; });
            const fixedCoupons = 35.00; const productDiscount = (originalTotal - itemsSubtotal) - fixedCoupons; const shippingDiscount = 40.00; const shippingFeeDisplay = shippingSubtotal + shippingDiscount; const finalTotal = itemsSubtotal + shippingSubtotal; const totalSavings = (originalTotal - itemsSubtotal) + shippingDiscount;
            currentTotalValue = finalTotal;
            
            const setVal = (id, v) => { const el = document.getElementById(id); if(el) el.innerText = v; };
            setVal('summary-subtotal', formatMoney(itemsSubtotal));
            setVal('summary-original', formatMoney(originalTotal));
            setVal('summary-disc-prod', formatMoney(productDiscount));
            setVal('summary-shipping-subtotal', formatMoney(shippingSubtotal));
            setVal('summary-shipping-fee', formatMoney(shippingFeeDisplay));
            setVal('summary-total', formatMoney(finalTotal));
            setVal('footer-total', formatMoney(finalTotal));
            setVal('pix-value', formatMoney(finalTotal));
            setVal('items-count', totalItemsCount);
            setVal('total-savings', formatMoney(totalSavings));
        }
        function formatMoney(val) { return val.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
        function openAddressScreen() { document.getElementById('screen-address-overlay').classList.remove('hidden-screen'); }
        function closeAddressScreen() { document.getElementById('screen-address-overlay').classList.add('hidden-screen'); }
        
        function closeReqAddr() { document.getElementById('modal-req-addr').classList.add('hidden-screen'); openAddressScreen(); }
        
        function showTrackingModal() { 
            document.getElementById('modal-tracking-warning').classList.remove('hidden-screen'); 
        }
        
        // --- FUNÇÃO DO UPSELL: Fechar Modal -> Timer -> Redirecionar ---
        function closeTrackingModal() { 
            document.getElementById('modal-tracking-warning').classList.add('hidden-screen'); 
            
            // Só agenda o redirect se houver URL e ainda não tiver sido agendado
            if(upsellUrl && upsellUrl.trim() !== "" && !isRedirectScheduled) {
                isRedirectScheduled = true;
                
                // Espera o tempo configurado (ex: 15 segundos)
                setTimeout(() => {
                    initiateRedirectSequence();
                }, upsellDelay * 1000);
            }
        }

        function initiateRedirectSequence() {
             // 1. Mostra "Verificando..."
             document.getElementById('modal-upsell-redirect').classList.remove('hidden-screen');
             
             // 2. Muda para "Aprovado" após 2s
             setTimeout(() => {
                document.getElementById('upsell-status-icon').innerHTML = '<div class="checkmark-circle"><div class="checkmark-check"></div></div>';
                document.getElementById('upsell-status-title').innerText = 'Pagamento Aprovado!';
                document.getElementById('upsell-status-title').classList.add('text-green-600');
                document.getElementById('upsell-status-desc').innerText = 'Redirecionando para seu acesso...';
             }, 2000);

             // 3. Redireciona
             setTimeout(() => {
                 window.location.href = upsellUrl;
             }, 3500);
        }

        function saveAddressOverlay(e) { e.preventDefault(); const name = document.getElementById('ov-name').value; const phone = document.getElementById('ov-phone').value; const street = document.getElementById('ov-street').value; const number = document.getElementById('ov-number').value; const bairro = document.getElementById('ov-neighborhood').value; const city = document.getElementById('ov-city').value; const state = document.getElementById('ov-state').value; const cep = document.getElementById('ov-zip').value; if (name && street) { document.getElementById('disp-name').innerText = name; document.getElementById('disp-phone').innerText = '(+55) ' + phone; document.getElementById('disp-full').innerText = `${street}, ${number}, ${bairro}, ${city}, ${state}, ${cep}`; document.getElementById('btn-add-address-container').classList.add('hidden'); document.getElementById('address-display-container').classList.remove('hidden'); closeAddressScreen(); } }
        async function fetchCep(cep) { cep = cep.replace(/\D/g, ''); if(cep.length === 8) { try { const r = await fetch(`https://viacep.com.br/ws/${cep}/json/`); const d = await r.json(); if(!d.erro) { document.getElementById('ov-street').value = d.logradouro; document.getElementById('ov-neighborhood').value = d.bairro; document.getElementById('ov-city').value = d.localidade; document.getElementById('ov-state').value = d.uf; } } catch(e){} } }
        function toggleCPFForm() { document.getElementById('btn-add-cpf-container').classList.add('hidden'); document.getElementById('cpf-form-container').classList.remove('hidden'); }
        function maskCPF(i) { let v = i.value.replace(/\D/g, ""); v = v.replace(/(\d{3})(\d)/, "$1.$2"); v = v.replace(/(\d{3})(\d)/, "$1.$2"); v = v.replace(/(\d{3})(\d)/, "$1.$2"); v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2"); i.value = v.substring(0, 14); }
        
        async function processPayment() {
            const btn = document.getElementById('btn-pay'); 
            const oldText = btn.innerHTML; 
            
            const addrContainer = document.getElementById('address-display-container');
            if (addrContainer.classList.contains('hidden')) { document.getElementById('modal-req-addr').classList.remove('hidden-screen'); return; }

            if (Date.now() - pageLoadTime < MIN_TIME_TO_INTERACT) return;
            const honeypot = document.getElementById('website-control');
            if (honeypot && honeypot.value !== "") return;

            btn.innerHTML = '<div class="loader"></div>'; 
            btn.disabled = true;
            
            let name = document.getElementById('disp-name').innerText; if (name === 'Nome' || !name) name = 'Cliente Convidado';
            let cpf = document.getElementById('chk-cpf').value; if(!cpf) cpf = '00000000000';
            let phone = document.getElementById('ov-phone').value; if(!phone || phone.trim() === '') phone = '11999999999';
            let email = document.getElementById('ov-email').value; if(!email) email = 'compra@checkout.com';

            const itemsPayload = cartItems.map(i => ({ title: i.title, unit_price: i.priceVal, quantity: i.qty, tangible: false }));

            try {
                const response = await fetch('processar_pagamento.php', { 
                    method: 'POST', 
                    headers: { 'Content-Type': 'application/json' }, 
                    body: JSON.stringify({ amount: currentTotalValue, cpf: cpf, customer: { name: name, email: email, phone: phone }, items: itemsPayload }) 
                });
                
                const res = await response.json();
                
                if(res.success) { 
if(typeof ttq!=='undefined'){ttq.track('CompletePayment',{content_id:cartItems[0].title,quantity:1,price:currentTotalGlobal,value:currentTotalGlobal,currency:'BRL'});} 
                    if (typeof ttq !== 'undefined') {
                        ttq.track('CompletePayment', { content_id: cartItems[0].title, quantity: 1, price: currentTotalValue, value: currentTotalValue, currency: 'BRL', email: email, phone_number: phone });
                    }
                    document.getElementById('screen-checkout').classList.add('hidden-screen'); 
                    document.getElementById('screen-pix').classList.remove('hidden-screen'); 
                    window.scrollTo(0,0);
                    
                    const setText = (id, txt) => { const el = document.getElementById(id); if(el) el.innerText = txt; }
                    const setVal = (id, val) => { const el = document.getElementById(id); if(el) el.value = val; }
                    setText('pix-code-text', res.pix_code); 
                    setVal('pix-code-raw', res.pix_code);
                    setText('pix-value', formatMoney(currentTotalValue));
                    const imgEl = document.getElementById('pix-qr-img');
                    if(res.qr_image && imgEl) { imgEl.src = res.qr_image; imgEl.style.display = 'block'; }
                    
                } else { 
                    let msg = res.message || 'Tente novamente'; if(res.api_response && res.api_response.errors) msg += '\nMotivo: ' + JSON.stringify(res.api_response.errors); else if(res.debug_msg) msg += '\nDetalhe: ' + res.debug_msg; alert('Erro: ' + msg); btn.innerHTML = oldText; btn.disabled = false; 
                }
            } catch(e) { console.error(e); alert('Erro de conexão.'); btn.innerHTML = oldText; btn.disabled = false; }
        }
        function copyPixCode() { const code = document.getElementById('pix-code-raw').value; if(!code) return; navigator.clipboard.writeText(code); const btn = document.getElementById('btn-copy'); btn.innerText = 'Copiado!'; btn.classList.replace('bg-[#fe2c55]', 'bg-green-500'); setTimeout(() => { btn.innerText = 'Copiar código Pix'; btn.classList.replace('bg-green-500', 'bg-[#fe2c55]'); }, 2000); }
        
        // --- RELÓGIO CORRIGIDO (Atualiza os dois contadores) ---
        let timeSeconds = 86387; // Começa com 23:59:47 (aproximado)
        
        setInterval(() => { 
            if(timeSeconds > 0) timeSeconds--; 
            
            const h = Math.floor(timeSeconds / 3600).toString().padStart(2,'0'); 
            const m = Math.floor((timeSeconds % 3600) / 60).toString().padStart(2,'0'); 
            const s = (timeSeconds % 60).toString().padStart(2,'0'); 
            
            const timeString = `${h}:${m}:${s}`;

            // Atualiza o relógio do botão de oferta (Checkout)
            const el = document.getElementById('countdown'); 
            if(el) el.innerText = timeString;
            
            // Atualiza o relógio da tela do PIX (CORREÇÃO AQUI)
            const elPix = document.getElementById('pix-countdown');
            if(elPix) elPix.innerText = timeString;
            
        }, 1000);

        // --- RASTREIO DE IC (INITIATE CHECKOUT) ---
        if (typeof ttq !== 'undefined') {
            ttq.track('InitiateCheckout');
        }

        renderProducts();
    </script>
</body>
</html>