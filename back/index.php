<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require "config.php";

$rota = $_GET["rota"] ?? "teste";
function teste() {
    echo json_encode(["mensagem" => "Back-end respondendo"]);
}
function listarAnimais($con) {
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function listarPorEspecie($con) {
    $especie = $_GET["especie"] ?? "";
    $stmt = $con->prepare("SELECT * FROM Animais WHERE especie = ?");
    $stmt->execute([$especie]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function listarPorRaca($con) {
    $raca = $_GET["raca"] ?? "";
    $stmt = $con->prepare("SELECT * FROM Animais WHERE raca = ?");
    $stmt->execute([$raca]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function calcularIdadeMedia($con) {
    $stmt = $con->prepare("SELECT AVG(idade) as idade_media FROM Animais");
    $stmt->execute();
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
}
function listarServicos($con) {
    $stmt = $con->query("SELECT * FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function listarServicosPorCategoria($con) {
    $categoria = $_GET["categoria"] ?? "";
    $stmt = $con->prepare("SELECT * FROM Servicos WHERE categoria = ?");
    $stmt->execute([$categoria]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function calcularPrecoMedioServicos($con) {
    $stmt = $con->prepare("SELECT AVG(preco) as preco_medio FROM Servicos");
    $stmt->execute();
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
}
function listarServicosPorPrecoMaximo($con) {
    $preco = $_GET["preco"] ?? 0;
    $stmt = $con->prepare("SELECT * FROM Servicos WHERE preco <= ?");
    $stmt->execute([$preco]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
switch ($rota) {
    case "animais":
        listarAnimais($con);
        break;
    case "animais/especie":
        listarPorEspecie($con);
        break;
    case "animais/raca":
        listarPorRaca($con);
        break;
    case "animais/idade-media":
        calcularIdadeMedia($con);
        break;
    case "servicos":
        listarServicos($con);
        break;
    case "servicos/categoria":
        listarServicosPorCategoria($con);
        break;
    case "servicos/media-preco":
        calcularPrecoMedioServicos($con);
        break;
    case "servicos/preco-maximo":
        listarServicosPorPrecoMaximo($con);
        break;
    default:
        teste();
        break;
}