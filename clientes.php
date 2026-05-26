<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Visitantes</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="container">
        <h1>Visitantes</h1>
        <form class="cadastro">
            <div class="grupo">
                <div class="field pequeno">
                    <label for="cpf">CPF</label>
                    <input type="text" id="cpf" name="cpf">
                </div>

                <div class="field grande">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome">
                </div>
            </div>

            <div class="grupo">
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>

                <div class="field">
                    <label for="whatsapp">WhatsApp</label>
                    <input type="text" id="whatsapp" name="whatsapp" maxlength="14">
                </div>
            </div>

            <div class="grupo">
                <div class="field pequeno">
                    <label for="uf">UF</label>

                    <select id="uf" name="uf">
                        <option value="SP">São Paulo</option>
                        <option value="SC">Santa Catarina</option>
                        <option value="PR">Paraná</option>
                        <option value="RS">Rio Grande do Sul</option>
                    </select>
                </div>

                <div class="field pequeno">
                    <label for="nrgrupo">Pessoas do grupo</label>
                    <input type="number" id="nrgrupo" name="nrgrupo">
                </div>
            </div>

            <div class="grupo">
                <div class="field">
                    <label for="experiencia">Experiência</label>

                    <select id="experiencia" name="experiencia">
                        <option value="iniciante">Visita Guiada</option>
                        <option value="intermediario">Sopro</option>
                        <option value="cerveja">Degustação cerveja</option>
                        <option value="vinho">Degustação Vinho</option>
                    </select>
                </div>

                <div class="field">
                    <label for="indicacao">Indicação</label>

                    <select id="indicacao" name="indicacao">
                        <option value="amigo">Amigo</option>
                        <option value="social">Redes Sociais</option>
                        <option value="anuncio">Anúncio</option>
                        <option value="hotel">Hotel</option>
                    </select>
                </div>
            </div>

            <div class="grupo">
                <div class="field">
                    <label for="localcadastro">Local cadastro</label>

                    <select id="localcadastro" name="localcadastro">
                        <option value="fabrica">Fábrica</option>
                        <option value="feira">Feira</option>
                    </select>
                </div>
            </div>

            <button type="submit">Enviar</button>

        </form>

    </div>

</body>
</html>