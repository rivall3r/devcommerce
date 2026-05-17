<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevCommerce</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="assets/js/script.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="assets/img/favicon.png">

</head>
<body>

<header class="navbar">
    <div class="logo">DEVCOMMERCE</div>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Buscar produtos...">
    </div>

    <div class="nav-actions">

    <button id="themeToggle">🌙</button>

    <?php if(isset($_SESSION['usuario'])): ?>
        <?php $primeiroNome = explode(" ", $_SESSION['usuario'])[0]; ?>

        <span style="font-weight:500">👤 <?php echo $primeiroNome; ?></span>

        <a href="minhas-compras.php"><button>Minhas Compras</button></a>
        <a href="logout.php"><button>Sair</button></a>

    <?php else: ?>
        <button id="loginBtn">Login</button>
    <?php endif; ?>

    <div class="cart">
        🛒
        <span id="cartCount">0</span>
    </div>

</div>
</header>

<section class="banner">
    <div class="banner-content">

    


        <div class="textorgb">
            <h1>DEVCOMMERCE:</h1>
         </div>

         <h2 style="color:black; background:rgba(255,255,255); padding:10px; margin: 10px; border-radius:10px">A melhor loja dedicada exclusivamente para desenvolvedores</h2>
        <p style="color: black; background:rgba(255,255,255, 0.15); padding:10px; margin: 10px; border-radius:10px">Encontre teclados mecânicos, mouses, headsets, monitores, mousepads, webcams e outros periféricos desenvolvidos para aumentar conforto, precisão e produtividade durante longas horas de estudo, desenvolvimento ou momento de jogatina.</p>

            <button onclick="document.getElementById('footer').scrollIntoView({behavior:'smooth'})">
    Explorar Agora
            </button>
    </div>
</section>

<section class="category-section">
    <div class="section-title">
        <h2>Acessórios (Novidade)!</h2>
    </div>
    <div class="carousel">
        <?php
        include 'includes/conexao.php';
        $sql = "SELECT * FROM produtos WHERE categoria = 'acessorios'";
        $result = $conn->query($sql);
        while($produto = $result->fetch_assoc()){
        ?>
        <div class="product-card"
            data-name="<?php echo htmlspecialchars($produto['nome']); ?>"
            data-desc="<?php echo htmlspecialchars($produto['descricao'] ?? ''); ?>"
            data-quantidade="<?php echo $produto['quantidade'] ?? '—'; ?>"
            data-fornecedor="<?php echo htmlspecialchars($produto['fornecedor'] ?? ''); ?>">
            <div class="product-image">
                <img src="assets/img/<?php echo $produto['imagem']; ?>" alt="<?php echo $produto['nome']; ?>">
            </div>
            <h3><?php echo $produto['nome']; ?></h3>
            <p>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
            <button class="add-cart">Adicionar</button>
        </div>
        <?php } ?>
    </div>
    <br><br><hr>
</section>

<section class="category-section">
    <div class="section-title">
        <h2>Periféricos</h2>
    </div>
    <div class="carousel">
        <?php
        $sql = "SELECT * FROM produtos WHERE categoria = 'perifericos'";
        $result = $conn->query($sql);
        while($produto = $result->fetch_assoc()){
        ?>
        <div class="product-card"
            data-name="<?php echo htmlspecialchars($produto['nome']); ?>"
            data-desc="<?php echo htmlspecialchars($produto['descricao'] ?? ''); ?>"
            data-quantidade="<?php echo $produto['quantidade'] ?? '—'; ?>"
            data-fornecedor="<?php echo htmlspecialchars($produto['fornecedor'] ?? ''); ?>">
            <div class="product-image">
                <img src="assets/img/<?php echo $produto['imagem']; ?>" alt="<?php echo $produto['nome']; ?>">
            </div>

            <br>

            <h3><?php echo $produto['nome']; ?></h3>
            <p>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
            <button class="add-cart">Adicionar</button>
        </div>
        <?php } ?>
    </div>
    <br><br><br><hr>
</section>

<section class="category-section">
    <div class="section-title">
        <h2>Livros</h2>
    </div>
    <div class="carousel">
        <?php
        $sql = "SELECT * FROM produtos WHERE categoria = 'livros'";
        $result = $conn->query($sql);
        while($produto = $result->fetch_assoc()){
        ?>
        <div class="product-card"
            data-name="<?php echo htmlspecialchars($produto['nome']); ?>"
            data-desc="<?php echo htmlspecialchars($produto['descricao'] ?? ''); ?>"
            data-quantidade="<?php echo $produto['quantidade'] ?? '—'; ?>"
            data-fornecedor="<?php echo htmlspecialchars($produto['fornecedor'] ?? ''); ?>">
            <div class="product-image">
                <img src="assets/img/<?php echo $produto['imagem']; ?>" alt="<?php echo $produto['nome']; ?>">
            </div>
            <h3><?php echo $produto['nome']; ?></h3>
            <p>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
            <button class="add-cart">Adicionar</button>
        </div>
        <?php } ?>
    </div>
</section>

<div class="modal" id="loginModal">
    <div class="modal-content">
        <span class="close" id="closeModal">&times;</span>
        <div class="auth-tabs">
            <button type="button" class="tab-btn active" id="showLogin">Login</button>
            <button type="button" class="tab-btn" id="showRegister">Cadastro</button>
        </div>
        <form action="login.php" method="POST" id="loginForm">
            <h2>Login</h2>
            <input type="email" name="email" placeholder="Seu email" required>
            <input type="password" name="senha" placeholder="Sua senha" required>
            <button type="submit">Entrar</button>
        </form>
        <form action="cadastro.php" method="POST" id="registerForm">
            <h2>Cadastro</h2>
            <input type="text" name="nome" placeholder="Seu nome" required>
            <input type="email" name="email" placeholder="Seu email" required>
            <input type="password" name="senha" placeholder="Sua senha" required>
            <button type="submit">Cadastrar</button>
        </form>
    </div>
</div>

<div class="modal" id="cartModal">
    <div class="modal-content">
        <span class="close" id="closeCart">&times;</span>
        <h2>🛒 Carrinho</h2>
        <div id="cartItems">
            <p id="emptyCart">Nenhum produto adicionado.</p>
        </div>
        <hr style="margin: 20px 0; opacity: 0.2">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px">
            <strong style="font-size:18px">Total: R$ <span id="cartTotal">0,00</span></strong>
            <a href="minhas-compras.php">
                <button id="buyBtn">Finalizar Compra</button>
            </a>
        </div>
    </div>
</div>

<div class="modal" id="productModal">
    <div class="modal-content" style="width:700px; display:flex; gap:30px; align-items:flex-start">

        <span class="close" id="closeProduct">&times;</span>

        <img id="modalImg" src="" style="width:300px; height:300px; object-fit:contain; border-radius:16px; background:var(--card); flex-shrink:0">

        <div style="flex:1; display:flex; flex-direction:column; gap:12px">
            <h2 id="modalTitle"></h2>
            <strong id="modalPrice" style="font-size:28px"></strong>

            <p id="modalDesc" style="opacity:0.6; font-size:14px"></p>

            <button id="addCartModal" class="add-cart-modal">Adicionar ao Carrinho</button>

            <a href="minhas-compras.php">
                <button style="width:100%; padding:14px; border:none; border-radius:12px; background:green; color:white; cursor:pointer; font-size:15px">
                    Comprar Agora
                </button>
            </a>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>