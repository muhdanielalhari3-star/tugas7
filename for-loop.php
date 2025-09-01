<table border='1'>
    <tr>
        <th>NO</th>
        <th>NAMA</th>
    </tr>
    <?php
    for ($x = 0; $x <= 1000; $x++) {
        echo "
        <tr>
            <td>".$x."</td>
            <td>abim imut ".$x."</td>
        </tr>";
    }
    ?>
</table>