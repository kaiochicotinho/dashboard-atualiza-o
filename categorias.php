<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Usuários</title>

    <link rel="stylesheet" href="dash.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
       <div class= "dashboard-container">
        <?php include 'menu.php'; ?>
<main>
    <table class="tabela-usuarios">
    <div class="header-content">
         <div class="header-title">
              <h2> gestão de categorias</h2>
              <p>visualize e gerencie as categorias do blog.</p>
         </div>   

         <button class="btn-add" id="btnAddCategoria"><i class="fa-solid fa-plus"></i> Adicionar Categoria</button>
</div>

<!-- Modal de cadastro/edição -->
<div id="modal-categoria" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center;">
    <div style="background:#fff; padding:20px; border-radius:8px; width:420px; box-shadow:0 4px 18px rgba(0,0,0,0.2); margin:auto;">
        <h3 id="modal-titulo">Adicionar Categoria</h3>
        <div style="margin:10px 0;">
            <label>Nome da categoria</label>
            <input type="text" id="categoria-nome" style="width:100%; padding:8px; margin-top:6px;">
        </div>
        <div style="margin:10px 0;">
            <label>Status</label>
            <select id="categoria-status" style="width:100%; padding:8px; margin-top:6px;">
                <option value="Ativo">Ativo</option>
                <option value="Inativo">Inativo</option>
            </select>
        </div>
        <div style="text-align:right; margin-top:12px;">
            <button id="btnSalvarCategoria" style="background:green; color:#fff; padding:8px 12px; border:none; border-radius:4px;">Salvar</button>
            <button id="btnCancelarCategoria" style="margin-left:8px; padding:8px 12px;">Cancelar</button>
        </div>
    </div>
</div>

<div class="table-responsive">
    <thead>
        <tr>
            <th>ID</th>
            <th>NOME</th>
            <th>STATUS</th>
            <th>AÇÕES</th>
        </tr>
    </thead>
    <tbody id="tabela-categorias">
    </tbody>
    <tfoot>
        <tr>
           <td colspan="4" align="right">Informção da quantidade de categorias... <span id="count-categorias"></span></td>
        </tr>
    </tfoot>
    </table>
</main>
</div>

<script>
const catKey = 'categorias_list_v1';
let categorias = JSON.parse(localStorage.getItem(catKey)) || [
    {nome:'Tecnlogia', status:'Ativo'},
    {nome:'Programação', status:'Ativo'},
    {nome:'Automação', status:'Ativo'}
];
let editIndex = -1;

function mostrarCategorias(){
    const tbody = document.getElementById('tabela-categorias');
    tbody.innerHTML = '';
    categorias.forEach((c, i) => {
        tbody.innerHTML += `
        <tr>
            <td>${String(i+1).padStart(2,'0')}</td>
            <td>${c.nome}</td>
            <td><span class="${c.status === 'Ativo' ? 'Ativo' : 'Inativo'}" onclick="toggleCategoriaStatus(${i})">${c.status}</span></td>
            <td>
                <button class="btn-editar" onclick="abrirModalEditar(${i})"><i class="fa-solid fa-pen"></i></button>
                <button class="btn-editar" onclick="excluirCategoria(${i})"><i class="fa-solid fa-trash"></i></button>
            </td>
        </tr>`;
    });
    document.getElementById('count-categorias').innerText = categorias.length;
}

function salvarLocal(){
    localStorage.setItem(catKey, JSON.stringify(categorias));
}

document.getElementById('btnAddCategoria').addEventListener('click', ()=>{
    editIndex = -1;
    document.getElementById('modal-titulo').innerText = 'Adicionar Categoria';
    document.getElementById('categoria-nome').value = '';
    document.getElementById('categoria-status').value = 'Ativo';
    document.getElementById('modal-categoria').style.display = 'flex';
});

document.getElementById('btnCancelarCategoria').addEventListener('click', ()=>{
    document.getElementById('modal-categoria').style.display = 'none';
});

document.getElementById('btnSalvarCategoria').addEventListener('click', ()=>{
    const nome = document.getElementById('categoria-nome').value.trim();
    const status = document.getElementById('categoria-status').value;
    if(!nome){ alert('Preencha o nome da categoria'); return; }

    if(editIndex === -1){
        categorias.unshift({nome, status});
    } else {
        categorias[editIndex].nome = nome;
        categorias[editIndex].status = status;
    }
    salvarLocal();
    mostrarCategorias();
    document.getElementById('modal-categoria').style.display = 'none';
});

function excluirCategoria(i){
    if(!confirm('Confirmar exclusão?')) return;
    categorias.splice(i,1);
    salvarLocal();
    mostrarCategorias();
}

function abrirModalEditar(i){
    editIndex = i;
    document.getElementById('modal-titulo').innerText = 'Editar Categoria';
    document.getElementById('categoria-nome').value = categorias[i].nome;
    document.getElementById('categoria-status').value = categorias[i].status;
    document.getElementById('modal-categoria').style.display = 'flex';
}

function toggleCategoriaStatus(i){
    categorias[i].status = categorias[i].status === 'Ativo' ? 'Inativo' : 'Ativo';
    salvarLocal();
    mostrarCategorias();
}

mostrarCategorias();
</script>
<?php include 'footer.php'; ?>
</body>
</html>
