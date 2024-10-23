<?php
function ordenarProductos($products, $order, $direction) {
    // Debug: Mostrar el array de productos antes de ordenar
    echo '<pre>Array de productos antes de ordenar:';
    print_r($products);
    echo '</pre>';

    $direction = strtolower($direction) === 'asc' ? 'asc' : 'desc';

    switch ($order) {
        case 'price':
            usort($products, function($a, $b) use ($direction) {
                if (!isset($a['preu']) || !isset($b['preu'])) return 0; 
                return ($direction === 'asc') ? $a['preu'] <=> $b['preu'] : $b['preu'] <=> $a['preu'];
            });
            break;

        case 'likes':
            usort($products, function($a, $b) use ($direction) {
                if (!isset($a['likes']) || !isset($b['likes'])) return 0;
                return ($direction === 'asc') ? $a['likes'] <=> $b['likes'] : $b['likes'] <=> $a['likes'];
            });
            break;

        default:
            return $products;
    }

    // Debug: Mostrar el array de productos después de ordenar
    echo '<pre>Array de productos después de ordenar:';
    print_r($products);
    echo '</pre>';

    return $products;
}
?>
