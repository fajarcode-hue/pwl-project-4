<?php
$no = array(1,2,3,4,5);
$nama = array("Raka","Roki","Roku","Roni","Sani"); 
$jabatan = array("Staff","Direktur","Manager","Sekretaris","Staff");

echo "<table border=1 width=300>";
    echo "<tr>";
        echo "<td>No</td>";
        echo "<td>Nama</td>";
        echo "<td>Jabatan</td>";
    echo "</tr>";
    
    for($i=0;$i<count($no);$i++){
        echo "<tr>";
            echo "<td>".$no[$i]."</td>";
            echo "<td>".$nama[$i]."</td>";
            echo "<td>".$jabatan[$i]."</td>";
        echo "</tr>";
    }
echo "</table>";
?>