<?php
// URL do feed RSS
$feed_url = 'https://rss.app/feeds/shLQspRhwwu7RACS.xml';

// Carrega o feed RSS usando SimpleXML
$xml = simplexml_load_file($feed_url);

// Verifica se o feed foi carregado com sucesso
if ($xml) {
    // Calcula o índice do item a ser exibido com base no tempo atual
    $items = $xml->channel->item;
    $totalItems = count($items);
    $currentTime = time();
    $refreshInterval = 30; // 30 segundos
    $currentIndex = floor(($currentTime % ($totalItems * $refreshInterval)) / $refreshInterval);
    
    // Obtém o item a ser exibido
    $item = $items[$currentIndex];
    
    $title = (string)$item->title; // Título da notícia
    $description = (string)$item->description; // Descrição da notícia
    $link = (string)$item->link; // Link para a notícia

    // Exibe o título, a descrição e um link para a notícia
    echo '<h2>' . $title . '</h2>';
    echo '<p>' . $description . '</p>';
    echo '<a href="' . $link . '">Leia mais</a>';
} else {
    echo 'Não foi possível carregar o feed RSS.';
}
?>
