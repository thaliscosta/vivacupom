

<?php
// Defina as credenciais de autenticação
$clientId = '1425541';
$clientSecret = '03fe83d9-626f-4f44-b9a7-a4149dd4a7e7';

// Obtenha o token de acesso via OAuth2
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.awin.com/oauth/token');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'grant_type' => 'client_credentials',
    'client_id' => $clientId,
    'client_secret' => $clientSecret
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$accessToken = $data['access_token'];

// Defina o ID do anunciante cujo feed de produtos você deseja acessar
$advertiserId = '17806';

// Faça a requisição para a API de Feeds de Produtos
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.awin.com/publishers/{SEU_PUBLISHER_ID}/product-feeds?advertiserId={$advertiserId}");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer {$accessToken}"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// Converta a resposta JSON em um array associativo
$productFeeds = json_decode($response, true);

// Exiba os dados do feed de produtos
foreach ($productFeeds as $feed) {
    echo "Produto: {$feed['productName']}\n";
    echo "Preço: {$feed['price']}\n";
    echo "URL: {$feed['url']}\n";
    echo "Imagem: {$feed['imageUrl']}\n";
    echo "Descrição: {$feed['description']}\n";
    echo "--------------------------\n";
}
?>
