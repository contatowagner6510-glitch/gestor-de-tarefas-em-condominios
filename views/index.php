<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Site de Condominio">
    <meta name="keywords" content="Seu Condominio, Condominio, Gestão de Condominio">
    <meta name="author" content="Wagner Gustavo Ribeiro Batista, wagner.contato6510@gmail.com">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#23235B">
    <meta http-equiv="content-language" content="pt-BR">
    <meta property="og:title" content="Seu Condominio, cadastro de tarefas">
    <meta property="og:description" content="cadastro de tarefas do seu Condominio">
    <meta property="og:image" content="https://seudominio.com/imagem-condominio.jpg">
    <meta property="og:url" content="https://seudominio.com">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Seu Condominio">


    <title>Home Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

        <link rel="stylesheet" href="../views/assets/style.css">
</head>

<body>
    <main>


        <header>
            <div class="hamburguer">

                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>

            <img class="logo" src="../views/public/img/logo.png" alt="logo" width="150" height="100">

            <a href="loginusuario.html">nome do user</a>
            <!-- dropdown -->
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    Bosque do cerrado
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Bosque do cerrado</a></li>

                </ul>
            </div>

        </header>

        <!-- ACCORDION CRIAÇÃO NOVA TAREFA -->
        <button class="accordion" id="button">Cadastrar Nova Tarefa</button>
        <div class="panel">

            <!-- FORMULARIO CADASTRO -->
            <form  method="post" class="formulario-cadastro">

                <!-- div doble para deixar no grid todo o formulario menos os botões -->
                <div class="doble">
                    <label for="id-tarefa">Nome da Tarefa</label><br>
                    <input type="text" name="nome-tarefa" id="id-tarefa" required>



                    <label for="date">Data de Inicio</label>
                    <label for="date">Data de Fim</label>
                    <input type="date" name="data-inicio" id="data-inicio" required>
                    <input type="date" name="data-fim" id="data-fim" required>



                    <label for="custo">Custo Estimado</label>
                    <label for="status">Status da Tarefa</label>
                    <input type="number" name="custo" id="custo" placeholder="R$" required>
                    <select name="status" id="status" required>
                        <option value="pendente">Pendente</option>
                        <option value="em-andamento">Em Andamento</option>
                        <option value="concluido">Concluído</option>
                    </select>
                </div>

                <br>
                <div class="botoes">
                    <button type="button" class="btn btn-primary">Voltar</button>

                    <button type="button" class="btn btn-success">Salvar</button>
                </div>
            </form>
        </div>

        <div class="tarefas">
          
            <!-- ACCORDION TAREFAS E COMENTARIOS -->
            <div class="accordion" id="tarefas-accordion">

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true"
                            aria-controls="panelsStayOpen-collapseOne">
                            TAREFA 1
                        </button>
                    </h2>
                    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="info-tar">
                                <P>INFORMAÇÕES DA TAREFA 1</P>
                            </div>
                            <br>
                            <div class="comentarios">
                                <form class="comment-form" action="" method="POST">
                                    <input type="text" name="autor" placeholder="Seu nome" required />
                                    <textarea name="texto" placeholder="Escreva um comentário..." required></textarea>
                                    <button type="submit">Comentar</button>

                                </form>

                                <div class="comentarios-lista">
                                    Aqui serão exibidos os comentários
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false"
                                    aria-controls="panelsStayOpen-collapseTwo">
                                    TAREFA 2
                                </button>
                            </h2>
                            <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <div class="info-tar">

                </div>
                <br>
                <div class="comentarios">
                    <form class="comment-form" action="" method="POST">
                        <input type="text" name="autor" placeholder="Seu nome" required />
                        <textarea name="texto" placeholder="Escreva um comentário..." required></textarea>
                        <button type="submit">Comentar</button>

                    </form>

                    <div class="comentarios-lista">
                         Aqui serão exibidos os comentários
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        </div>

        </div>
        </div>

    </main>
    <script src="/views/public/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</body>

</html>