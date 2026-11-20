<?php
if (!isset($_SESSION['giohang'])) {
    $_SESSION['giohang'] = array();
}

function themhangvaogio($id, $soluong) {
    $_SESSION['giohang'][$id] = round($soluong, 0);
}

function capnhatsoluong($id, $soluong) {
    if (isset($_SESSION['giohang'][$id])) {
        $_SESSION['giohang'][$id] = round($soluong, 0);
    }
}

function xoamotmathang($id) {
    if (isset($_SESSION['giohang'][$id])) {
        unset($_SESSION['giohang'][$id]);
    }
}

function laygiohang() {
    $mh = array();
    $mh_db = new MATHANG();
    foreach ($_SESSION['giohang'] as $id => $soluong) {
        $m = $mh_db->laymathangtheoid($id);
        $dongia = $m['giaban'];
        $solg = intval($soluong);        
        $thtien = round($dongia * $soluong, 2);

        $mh[$id]['tenmathang'] = $m['tenmathang'];
        $mh[$id]['hinhanh'] = $m['hinhanh'];        
        $mh[$id]['giaban'] = $dongia;
        $mh[$id]['soluong'] = $solg;
        $mh[$id]['thanhtien'] = $thtien;
    }
    return $mh;
}

function demhangtronggio() {
    return count($_SESSION['giohang']);
}

function demsoluongtronggio() {
    $tongsl = 0;
    $giohang = laygiohang();
    foreach ($giohang as $item) {
        $tongsl += $item['soluong'];
    }
    return $tongsl;
}

function tinhtiengiohang() {
    $tong = 0;
    $giohang = laygiohang();
    foreach ($giohang as $mh) {
        $tong += $mh['giaban'] * $mh['soluong'];
    }
    return $tong;
}

function xoagiohang() {
    $_SESSION['giohang'] = array();
}
?>
