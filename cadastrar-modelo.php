<h1>Cadastrar Modelo</h1>

<?php
    $sql_marcas = "SELECT id_marca, nome_marca FROM marca ORDER BY nome_marca ASC";
    $res_marcas = $conn->query($sql_marcas);
?>

<form action="?page=salvar-modelo" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    <div class="mb-3">
        <label>Nome
            <input type="text" name="nome_modelo" class="form-control" required>
        </label>
    </div>
    <div class="mb-3">
        <label>Cor
            <input type="text" name="cor_modelo" class="form-control">
        </label>
    </div>
    <div class="mb-3">
        <label>Ano
            <input type="number" name="ano_modelo" class="form-control" min="1900" max="2100">
        </label>
    </div>
    <div class="mb-3">
        <label>Tipo
            <input type="text" name="tipo_modelo" class="form-control">
        </label>
    </div>

    <div class="mb-3">
        <label>Marca</label>
        <select name="marca_id_marca" class="form-select" required>
            <option value="">-- Selecione uma Marca --</option>
            <?php
                if ($res_marcas->num_rows > 0) {
                    while ($row_marca = $res_marcas->fetch_object()) {
                        print "<option value='{$row_marca->id_marca}'>{$row_marca->nome_marca}</option>";
                    }
                } else {
                    print "<option value='' disabled>Nenhuma marca cadastrada</option>";
                }
            ?>
        </select>
    </div>
    
    <div class="mb-3">
        <button type="submit" class="btn btn-dark">Enviar</button>
    </div>
</form>