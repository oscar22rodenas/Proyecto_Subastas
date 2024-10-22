<?php
function ordenarProductos($products, $order, $direction) {
    if ($order === 'price') {
        usort($products, function($a, $b) use ($direction) {
            if ($direction === 'asc') {
                return $a['preu'] <=> $b['preu'];
            } else {
                return $b['preu'] <=> $a['preu'];
            }
        });
    } elseif ($order === 'likes') {  // Ordenar por 'Me gusta'
        usort($products, function($a, $b) use ($direction) {
            if ($direction === 'asc') {
                return $a['likes'] <=> $b['likes'];
            } else {
                return $b['likes'] <=> $a['likes'];
            }
        });
    }
    return $products;
}
?>
