<h1>Cadastrar Venda</h1>

<?php
    $sql_clientes = "SELECT id_cliente, nome_cliente FROM cliente ORDER BY nome_cliente ASC";
    $res_clientes = $conn->query($sql_clientes);

    $sql_funcionarios = "SELECT id_funcionario, nome_funcionario FROM funcionario ORDER BY nome_funcionario ASC";
    $res_funcionarios = $conn->query($sql_funcionarios);

    $sql_modelos = "SELECT m.id_modelo, m.nome_modelo, ma.nome_marca 
                    FROM modelo AS m
                    JOIN marca AS ma ON m.marca_id_marca = ma.id_marca
                    ORDER BY m.nome_modelo ASC";
    $res_modelos = $conn->query($sql_modelos);
?>

<form action="?page=salvar-venda" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    <div class="mb-3">
        <label>Data da Venda</label>
        <input type="date" name="data_venda" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Valor da Venda (R$)</label>
        <input type="number" step="0.01" min="0" name="valor_venda" class="form-control" placeholder="Ex: 15000.50" required>
    </div>
    
    <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id_cliente" class="form-select" required>
            <option value="">-- Selecione um Cliente --</option>
            <?php
                if ($res_clientes && $res_clientes->num_rows > 0) {
                    while ($row = $res_clientes->fetch_object()) {
                        print "<option value='{$row->id_cliente}'>{$row->nome_cliente}</option>";
                    }
                } else {
                    print "<option value='' disabled>Nenhum cliente cadastrado</option>";
                }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Funcionário (Vendedor)</label>
        <select name="funcionario_id_funcionario" class="form-select" required>
            <option value="">-- Selecione um Funcionário --</option>
            <?php
                if ($res_funcionarios && $res_funcionarios->num_rows > 0) {
                    while ($row = $res_funcionarios->fetch_object()) {
                        print "<option value='{$row->id_funcionario}'>{$row->nome_funcionario}</option>";
                    }
                } else {
                    print "<option value='' disabled>Nenhum funcionário cadastrado</option>";
                }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Modelo do Veículo</label>
        <select name="modelo_id_modelo" class="form-select" required>
            <option value="">-- Selecione um Modelo --</option>
            <?php
                if ($res_modelos && $res_modelos->num_rows > 0) {
                    while ($row = $res_modelos->fetch_object()) {
                        print "<option value='{$row->id_modelo}'>{$row->nome_modelo} ({$row->nome_marca})</option>";
                    }
                } else {
                    print "<option value='' disabled>Nenhum modelo cadastrado</option>";
                }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-dark">Enviar</button>
    </div>
</form>