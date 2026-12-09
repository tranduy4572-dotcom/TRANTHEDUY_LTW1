<?php 
function formatPrice ($price, $currency = "đ")
{
    return number_format ($price, 0, ",", ".") . " $currency";
}
function getTotalQuantity($products){
    $total = 0;
    foreach ($products as $product){
        $total += $product["quantity"];
    }
    return $total;
}

function getTotalPrice ($products){
    $total = 0;
    foreach ($products as $product){
        $total += $product["quantity"] * $product["price"];
    }
    return $total;
    
}
function showProductTable ($products, $tableTitle){
    echo "<h3> $tableTitle</h3>" ;
    echo "<table class = 'table'>";

    echo "
    <thead>
        <tr>
            <th width ='60'> STT</th>
            <th width ='120'> Ma sp</th>
            <th>Ten San Pham</th>
            <th width ='120'>  SO luong </th>
            <th width ='120'> gia nhap </th>
        </tr>
    </thead>
    <tbody>
    ";
    foreach ($products as $key => $product) {
        echo "<tr>";
        echo "<td>" . ($key + 1) ."</td>";
        echo "<td>{$product['id']}</td>";
        echo "<td>{$product['proname']}</td>";
        echo "<td class = 'text-center'>{$product['quantity']}</td>";
        echo "<td class = 'text-end'>" . formatPrice($product['price']) . "</td>";
        echo"</tr>";
    }
    echo"
        </tbody>
        <tfoot>
            <tr>
                <td colspan = '3' class ='text-end' >tổng cộng</td>
                <td class = 'text-center'>" . getTotalQuantity($products) . "</td>
                <td></td>
            </tr>
        </tfoot>
    ";
    echo "</table>";
}
?>