<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Visitantes</h1>
    <form class="cadastro">
        <div class="field1">
            <label for="cpf">CPF:</label>
            <input class="nrcpf" type="text" id="cpf" name="cpf">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome"><br><br>
        </div>    

        <label for="email">Email:</label>
        <input type="email" id="email" name="email"><br><br>

        <label for="whatsapp">WhatsApp:</label>
        <input type="text" id="whatsapp" name="whatsapp" maxlength="14"><br><br>

        <label for="uf">UF:</label>
        <!-- <input type="select" id="uf" name="uf"> -->
         <select id="uf" name="uf">
            <option value="SP">São Paulo</option>
            <option value="SC">Santa Catarina</option>
            <option value="PR">Paraná</option>
            <option value="RS">Rio Grande do Sul</option>
        </select><br><br>

        <label for="nrgrupo">Pessoas do grupo:</label>
        <input type="number" id="nrgrupo" name="nrgrupo"><br><br>

        <label for="experiencia">Experiencia:</label>
        <select id="experiencia" name="experiencia">
            <option value="iniciante">Visita Guiada</option>
            <option value="intermediario">Sopro</option>
            <option value="cerveja">Degustação cerveja</option>
            <option value="vinho">Degustação Vinho</option>
        </select><br><br>

        <label for="indicacao">Indicação:</label>
        <select id="indicacao" name="indicacao">
            <option value="amigo">Amigo</option>
            <option value="social">Redes Sociais</option>
            <option value="anuncio">Anúncio</option>
            <option value="hotel">Hotel</option>
        </select><br><br>

        <label for="localcadastro">Local cadastro:</label>
        <select id="localcadastro" name="localcadastro">
            <option value="fabrica">Fábrica</option>
            <option value="feira">Feira</option>
        </select><br><br>

        <input type="submit" value="Enviar">

    </form>

</body>
</html>