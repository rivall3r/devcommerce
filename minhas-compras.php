<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: index.php");
}
$nomeUsuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Compras</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .compras-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    padding: 40px 50px;
    min-height: 80vh;
}

.box,
.box-total,
.box-usuario {
    background: var(--card);
    border-radius: 20px;
    padding: 30px;
}

.pagamento-imgs {
    display: flex;
    gap: 20px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.pagamento-imgs img {
    width: 140px;
    height: 90px;
    object-fit: contain;
    border-radius: 12px;
    border: 2px solid rgba(255,255,255,0.1);
    padding: 10px;
}

.volta-btn{
    display: inline-block;
    margin: 0 50px 20px;
    padding: 10px 24px;
    background: var(--primary);
    color: white;
    border-radius: 12px;
    text-decoration: none;
    font-size: 14px;
}

@media (max-width:768px){

    .volta-btn{
        display: block;
        width: 90%;
        margin: 0 auto 20px auto;
        text-align: center;
        padding: 14px;
        font-size: 16px;
        box-sizing: border-box;
    }

}

/* RESPONSIVO CELULAR */
@media (max-width: 768px){

    .compras-container{
        grid-template-columns: 1fr; /* vira uma coluna */
        padding: 20px;
    }

    .box,
    .box-total,
    .box-usuario{
        padding: 20px;
    }

    h1{
        font-size: 24px;
    }

    .box h2{
        font-size: 16px;
    }

    .compra-item{
        font-size: 14px;
        flex-direction: column;
        gap: 5px;
    }

    .pagamento-imgs{
        justify-content: center;
    }

    .pagamento-imgs img{
        width: 100px;
        height: 70px;
    }

    .box-total h2{
        font-size: 18px;
    }

    .box-usuario{
        flex-direction: column;
        text-align: center;
    }

    .box-usuario span{
        font-size: 16px;
    }

    .volta-btn{
        margin: 0 20px 20px;
        width: calc(100% - 40px);
        text-align: center;
        box-sizing: border-box;
    }


}
    </style>
</head>
<body>

<div style="padding: 30px 50px 0">
    <h1>- Minhas Compras:</h1>
</div>

<br>

<a class="volta-btn" href="index.php">← Voltar à loja</a>

<div class="compras-container">

    <!-- PRODUTOS -->
    <div class="box">
        <h2>Produtos</h2>
        <div id="listaCompras">
            <p class="empty-msg">Nenhum produto no carrinho.</p>
        </div>
    </div>

    <!-- FORMAS DE PAGAMENTO -->
    <div class="box">
        <h2>Formas de Pagamento</h2>
        <div class="pagamento-imgs">
            <a href="">
            <img id="img1" src="./assets/img/pix.png" alt="Pagamento 1">
            <img id="img2" src="./assets/img/cartao.png" alt="Pagamento 2">
            <a>
        </div>
        <p style="margin-top:30px; opacity:0.5; font-size:16px">Selecione sua forma de pagamento na finalização.</p>
    </div>

    <!-- TOTAL -->
    <div class="box-total">
        <h2>Total: R$ <span id="totalCompra">0,00</span></h2>
    </div>

    <!-- USUARIO -->
    <div class="box-usuario">
        <span>Carrinho de: 👤 <?php echo $nomeUsuario; ?></span>
    </div>

</div>

<script>
    const items = JSON.parse(localStorage.getItem('cartItems') || '[]');
    const total = localStorage.getItem('cartTotal') || '0,00';
    const lista = document.getElementById('listaCompras');
    const totalSpan = document.getElementById('totalCompra');

    totalSpan.textContent = total;

    if(items.length > 0){
        lista.innerHTML = '';
        items.forEach(item => {
            const div = document.createElement('div');
            div.className = 'compra-item';
            div.innerHTML = `
                <span>${item.nome} x${item.qty}</span>
                <span>R$ ${(item.preco * item.qty).toFixed(2).replace('.', ',')}</span>
            `;
            lista.appendChild(div);
        });
    }
</script>

</body>
</html>