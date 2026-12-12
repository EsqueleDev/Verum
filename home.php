<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <!--<link href="overlapBootstrap.css" rel="stylesheet">-->
    <link href="generalRules.css" rel="stylesheet">
</head>
<body>
    <?php include "assets/navbar.php"; ?>
    <?php include "assets/mobilenavbar.php"; ?>
    <div class="page-container container-feed">
        <div class="post-container">
            <div class="selection">
                <span class="chip theme-inverse active">Recomendações</span>
                <span class="chip theme-inverse">Amigos Apenas</span>
                <span class="chip theme-inverse">Sugestão 1</span>
                <span class="chip theme-inverse">Sugestão 2</span>
                <span class="chip theme-inverse">Sugestão 2</span>
                <span class="chip theme-inverse">Sugestão 2</span>
                <span class="chip theme-inverse">Sugestão 2</span>
            </div>
            <div id="postLoadContainer"></div>
        </div>
        <div class="aditional-desktop-container"><br>
            <center><img src="https://i.makeagif.com/media/1-01-2023/JtizP9.gif"></center>
        </div>
    </div>

    <!-- Tralha não visivel -->

    <dialog class="drawer drawer-start drawer-translucent" id="savePostDrawer">
        <div class="drawer-header">
            <h5 class="drawer-title" id="drawerTranslucentLabel">Salvar postagem</h5>
            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
        </div>
        <div class="drawer-body">
            Escolha uma pasta para salvar esta postagem:
        </div>
    </dialog>

    <dialog class="drawer drawer-start drawer-translucent" id="sharePostDrawer">
        <div class="drawer-header">
            <h5 class="drawer-title" id="drawerTranslucentLabel">Compartilhar postagem</h5>
            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
        </div>
        <div class="drawer-body">
            Escolha por onde quer compartilhar:
            <div id="shareOptions" class="row">

            </div>
        </div>
    </dialog>

    <navbar class="bottom-bar">
        <a href="#"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px" fill="#e3e3e3"><path d="M6,19H9V13h6v6h3V10L12,5.5L6,10v9ZM4,21V9l8-6l8,6V21H13V15H11v6H4Zm8-8.75Z"/></svg></a>
        <a href="#"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px" fill="#e3e3e3"><path d="M1,20V17.2q0-0.85 0.44-1.56q0.44-0.71 1.16-1.09q1.55-0.78 3.15-1.16T9,13t3.25,0.39t3.15,1.16q0.72,0.38 1.16,1.09T17,17.2V20H1Zm18,0V17q0-1.1-0.61-2.11q-0.61-1.01-1.74-1.74q1.27,0.15 2.4,0.51q1.13,0.36 2.1,0.89q0.9,0.5 1.38,1.11T23,17v3H19ZM6.18,10.83Q5,9.65 5,8T6.18,5.18T9,4t2.83,1.18T13,8t-1.17,2.82T9,12T6.18,10.83Zm11.65,0Q16.65,12 15,12q-0.27,0-0.7-0.06T13.6,11.8q0.67-0.8 1.04-1.78T15,8T14.64,5.97T13.6,4.2q0.35-0.13 0.7-0.16T15,4q1.65,0 2.82,1.18T19,8t-1.18,2.82ZM3,18H15V17.2q0-0.27-0.14-0.5q-0.14-0.22-0.36-0.35q-1.35-0.68-2.72-1.01T9,15T6.23,15.34T3.5,16.35Q3.28,16.48 3.14,16.7Q3,16.93 3,17.2V18Zm7.41-8.59Q11,8.82 11,8T10.41,6.59T9,6Q8.18,6 7.59,6.59Q7,7.18 7,8T7.59,9.41T9,10q0.83,0 1.41-0.59ZM9,18ZM9,8Z"/></svg></a>
        <a href="#"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px" fill="#e3e3e3"><path d="M9.25,22l-0.4-3.2q-0.32-0.13-0.61-0.3T7.68,18.13L4.7,19.38L1.95,14.63l2.58-1.95Q4.5,12.5 4.5,12.34q0-0.16 0-0.34t0-0.34t0.03-0.34L1.95,9.38L4.7,4.63L7.68,5.88Q7.95,5.68 8.25,5.5t0.6-0.3L9.25,2h5.5l0.4,3.2q0.33,0.13 0.61,0.3t0.56,0.38L19.3,4.63l2.75,4.75l-2.57,1.95q0.02,0.18 0.02,0.34t0,0.34t0,0.34t-0.05,0.34l2.57,1.95l-2.75,4.75l-2.95-1.25q-0.27,0.2-0.57,0.38t-0.6,0.3L14.75,22H9.25ZM11,20h1.98l0.35-2.65q0.78-0.2 1.44-0.59t1.21-0.94l2.47,1.03l0.98-1.7l-2.15-1.63q0.13-0.35 0.17-0.74T17.5,12t-0.05-0.79q-0.05-0.39-0.17-0.74l2.15-1.63l-0.98-1.7L15.98,8.2q-0.55-0.57-1.21-0.96T13.33,6.65L13,4H11.03L10.68,6.65Q9.9,6.85 9.24,7.24T8.03,8.17L5.55,7.15L4.58,8.85l2.15,1.6Q6.6,10.83 6.55,11.2T6.5,12q0,0.4 0.05,0.77t0.17,0.75L4.58,15.15l0.98,1.7L8.03,15.8q0.55,0.58 1.21,0.96t1.44,0.59L11,20Zm1.05-4.5q1.45,0 2.47-1.03T15.55,12T14.53,9.52T12.05,8.5q-1.47,0-2.49,1.02T8.55,12t1.01,2.47t2.49,1.03ZM12,12Z"/></svg></a>
    </navbar>

    <script src="scripts/index.js"></script>
</body>
</html>