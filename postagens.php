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
              <h2> gestão de postagens</h2>
              <p>visualize e gerencie as postagens do sistema.</p>
         </div>   

         <button class="btn-add" id="btnAddPost"><i class="fa-solid fa-plus"></i> Adicionar postagens</button>
</div>

<!-- Modal de cadastro/edição de post -->
<div id="modal-post" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center;">
    <div style="background:#fff; padding:20px; border-radius:8px; width:600px; box-shadow:0 4px 18px rgba(0,0,0,0.2); margin:auto;">
        <h3 id="modal-post-titulo">Adicionar Postagem</h3>
        <div style="margin:8px 0;"><label>Título</label><input id="post-titulo" style="width:100%; padding:8px; margin-top:6px;"></div>
        <div style="margin:8px 0;"><label>Conteúdo</label><textarea id="post-conteudo" style="width:100%; padding:8px; margin-top:6px; height:120px;"></textarea></div>
        <div style="margin:8px 0;"><label>Categoria</label><input id="post-categoria" style="width:100%; padding:8px; margin-top:6px;"></div>
        <div style="margin:8px 0;"><label>Status</label>
            <select id="post-status" style="width:100%; padding:8px; margin-top:6px;">
                <option>Ativo</option>
                <option>Inativo</option>
            </select>
        </div>
        <div style="text-align:right; margin-top:12px;">
            <button id="btnSalvarPost" style="background:green; color:#fff; padding:8px 12px; border:none; border-radius:4px;">Salvar</button>
            <button id="btnCancelarPost" style="margin-left:8px; padding:8px 12px;">Cancelar</button>
        </div>
    </div>
</div>

<div class="table-responsive">
    <thead>
        <tr>
            <th>ID</th>
            <th>TITULOS</th>
            <th>CONTEUDO</th>
            <th>CATEGORIA</th>
            <th>STATUS</th>
            <th>AÇÕES</th>
        </tr>
    </thead>
    <tbody id="tabela-postagens">
    </tbody>
    <tfoot>
        <tr>
           <td colspan="6" align="right">Informção da quantidade de postagens... <span id="count-posts"></span></td>
        </tr>
    </tfoot>
    </table>
</main>
</div>

<script>
const postKey = 'postagens_list_v1';
let posts = JSON.parse(localStorage.getItem(postKey)) || [
    {titulo:'As linguagens mais usadas', conteudo:'Esse artigo irá abordar...', categoria:'Tecnologia', status:'Ativo'},
    {titulo:'Automatizando com o N8N', conteudo:'Esse artigo irá abordar...', categoria:'Automação', status:'Ativo'}
];
let editPostIndex = -1;

function mostrarPosts(){
    const tbody = document.getElementById('tabela-postagens');
    tbody.innerHTML = '';
    posts.forEach((p,i)=>{
        tbody.innerHTML += `
        <tr>
            <td>${String(i+1).padStart(2,'0')}</td>
            <td>${p.titulo}</td>
            <td>${p.conteudo}</td>
            <td>${p.categoria}</td>
            <td><span class="${p.status === 'Ativo' ? 'Ativo' : 'Inativo'}" onclick="togglePostStatus(${i})">${p.status}</span></td>
            <td>
                <button class="btn-editar" onclick="abrirModalEditarPost(${i})"><i class="fa-solid fa-pen"></i></button>
                <button class="btn-editar" onclick="excluirPost(${i})"><i class="fa-solid fa-trash"></i></button>
            </td>
        </tr>`;
    });
    document.getElementById('count-posts').innerText = posts.length;
}

function salvarPosts(){ localStorage.setItem(postKey, JSON.stringify(posts)); }

document.getElementById('btnAddPost').addEventListener('click', ()=>{
    editPostIndex = -1;
    document.getElementById('modal-post-titulo').innerText = 'Adicionar Postagem';
    document.getElementById('post-titulo').value = '';
    document.getElementById('post-conteudo').value = '';
    document.getElementById('post-categoria').value = '';
    document.getElementById('post-status').value = 'Ativo';
    document.getElementById('modal-post').style.display = 'flex';
});

document.getElementById('btnCancelarPost').addEventListener('click', ()=>{ document.getElementById('modal-post').style.display = 'none'; });

document.getElementById('btnSalvarPost').addEventListener('click', ()=>{
    const titulo = document.getElementById('post-titulo').value.trim();
    const conteudo = document.getElementById('post-conteudo').value.trim();
    const categoria = document.getElementById('post-categoria').value.trim();
    const status = document.getElementById('post-status').value;
    if(!titulo){ alert('Preencha o título'); return; }

    if(editPostIndex === -1){
        posts.unshift({titulo,conteudo,categoria,status});
    } else {
        posts[editPostIndex] = {titulo,conteudo,categoria,status};
    }
    salvarPosts();
    mostrarPosts();
    document.getElementById('modal-post').style.display = 'none';
});

function excluirPost(i){ if(!confirm('Confirmar exclusão?')) return; posts.splice(i,1); salvarPosts(); mostrarPosts(); }

function abrirModalEditarPost(i){
    editPostIndex = i;
    const p = posts[i];
    document.getElementById('modal-post-titulo').innerText='Editar Postagem';
    document.getElementById('post-titulo').value=p.titulo;
    document.getElementById('post-conteudo').value=p.conteudo;
    document.getElementById('post-categoria').value=p.categoria;
    document.getElementById('post-status').value=p.status;
    document.getElementById('modal-post').style.display='flex';
}

function togglePostStatus(i){
    posts[i].status = posts[i].status === 'Ativo' ? 'Inativo' : 'Ativo';
    salvarPosts();
    mostrarPosts();
}

mostrarPosts();
</script>

<?php include 'footer.php'; ?>


</body>
</html>

       