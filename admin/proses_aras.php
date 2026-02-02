<?php
include '../config/koneksi.php';
mysqli_query($conn,"DELETE FROM hasil");
$q=mysqli_query($conn,"SELECT * FROM pegawai");
while($p=mysqli_fetch_array($q)){
$total=0;
$n=mysqli_query($conn,"SELECT p.nilai,k.bobot FROM penilaian p JOIN kriteria k ON p.kriteria_id=k.id WHERE p.pegawai_id='$p[id]'");
while($d=mysqli_fetch_array($n)){
$total+=$d['nilai']*$d['bobot'];
}
mysqli_query($conn,"INSERT INTO hasil (pegawai_id,nilai_akhir) VALUES ('$p[id]','$total')");
}
$rank=1;
$r=mysqli_query($conn,"SELECT * FROM hasil ORDER BY nilai_akhir DESC");
while($h=mysqli_fetch_array($r)){
mysqli_query($conn,"UPDATE hasil SET ranking='$rank' WHERE id='$h[id]'");
$rank++;
}
echo "Selesai";
?>