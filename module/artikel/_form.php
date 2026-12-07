<?php
// Helper form & validasi artikel (bukan route; tidak ada di whitelist)
const ARTIKEL_STATUS = ["draft" => "Draft", "publish" => "Publish"];
const ARTIKEL_TAG = ["PHP" => "PHP", "MySQL" => "MySQL", "OOP" => "OOP", "HTML" => "HTML", "CSS" => "CSS"];

function buatFormArtikel(array $kategori, $submit)
{
    $opsiKategori = ["" => "-- Pilih kategori --"];
    foreach ($kategori as $k) $opsiKategori[$k["id"]] = $k["nama"];

    $form = new Form("", $submit);
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori_id", "Kategori", "select", $opsiKategori, ["required" => true]);
    $form->addField("status", "Status", "select", ARTIKEL_STATUS, ["default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", ARTIKEL_TAG);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    return $form;
}

// Mengembalikan [data bersih, array error]
function validasiArtikel(array $post, array $kategori)
{
    $idValid = array_map(fn($k) => (string)$k["id"], $kategori);
    $tagPost = isset($post["tag"]) && is_array($post["tag"]) ? $post["tag"] : [];

    $data = [
        "judul"       => trim($post["judul"] ?? ""),
        "kategori_id" => (string)($post["kategori_id"] ?? ""),
        "status"      => $post["status"] ?? "",
        "tag"         => array_values(array_intersect($tagPost, array_keys(ARTIKEL_TAG))),
        "isi"         => trim($post["isi"] ?? "")
    ];

    $err = [];
    if ($data["judul"] === "") $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($data["judul"]) > 200) $err["judul"] = "Judul maksimal 200 karakter.";
    if (!in_array($data["kategori_id"], $idValid, true)) $err["kategori_id"] = "Pilih kategori yang valid.";
    if (!array_key_exists($data["status"], ARTIKEL_STATUS)) $err["status"] = "Status tidak valid.";
    if ($data["isi"] === "") $err["isi"] = "Isi wajib diisi.";

    return [$data, $err];
}
?>
