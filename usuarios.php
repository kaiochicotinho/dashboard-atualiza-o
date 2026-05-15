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
              <h2> gestão de usuarios</h2>
              <p>visualize e gerencie as permissoes de usuario do sistema.</p>
         </div>   

         <button class="btn-add" id="btnAddUsuario"><i class="fa-solid fa-plus"></i> Adicionar Usuário</button>
</div>

<!-- Modal de cadastro/edição de usuário -->
<div id="modal-usuario" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center;">
    <div style="background:#fff; padding:20px; border-radius:8px; width:480px; box-shadow:0 4px 18px rgba(0,0,0,0.2); margin:auto;">
        <h3 id="modal-usuario-titulo">Adicionar Usuário</h3>
        <div style="margin:8px 0;"><label>Nome</label><input id="usuario-nome" style="width:100%; padding:8px; margin-top:6px;"></div>
        <div style="margin:8px 0;"><label>E-mail</label><input id="usuario-email" style="width:100%; padding:8px; margin-top:6px;"></div>
        <div style="margin:8px 0;"><label>Acesso</label>
            <select id="usuario-acesso" style="width:100%; padding:8px; margin-top:6px;">
                <option>Administrador</option>
                <option>Editor</option>
                <option>Usuário</option>
            </select>
        </div>
        <div style="margin:8px 0;"><label>Status</label>
            <select id="usuario-status" style="width:100%; padding:8px; margin-top:6px;">
                <option>Ativo</option>
                <option>Inativo</option>
            </select>
        </div>
        <div style="text-align:right; margin-top:12px;">
            <button id="btnSalvarUsuario" style="background:green; color:#fff; padding:8px 12px; border:none; border-radius:4px;">Salvar</button>
            <button id="btnCancelarUsuario" style="margin-left:8px; padding:8px 12px;">Cancelar</button>
        </div>
    </div>
</div>

<div class="table-responsive">
    <thead>
        <tr>
            <th>ID</th>
            <th>NOME</th>
            <th>E-MAIL</th>
            <th>ACESSO</th>
            <th>STATUS</th>
            <th>AÇÕES</th>
        </tr>
    </thead>
    <tbody id="tabela-usuarios-list">
    </tbody>
    <tfoot>
        <tr>
           <td colspan="6" align="right">Informção da quantidade de usuarios... <span id="count-usuarios"></span></td>
        </tr>
    </tfoot>
    </table>
</main>
</div>
<script>
const userKey = 'usuarios_list_v1';
let usuariosList = JSON.parse(localStorage.getItem(userKey)) || [
    {nome:'Kaio Henrique', email:'kaio@unifev.edu.br', acesso:'Administrador', status:'Ativo'},
    {nome:'Ana Souza', email:'ana.souza@email.com', acesso:'Editor', status:'Ativo'},
    {nome:'Carlos Lima', email:'carlos.lima@servidor.com', acesso:'Usuário', status:'Inativo'}
];
let editUserIndex = -1;

function mostrarUsuarios(){
    const tbody = document.getElementById('tabela-usuarios-list');
    tbody.innerHTML = '';
    usuariosList.forEach((u,i)=>{
        tbody.innerHTML += `
        <tr>
            <td>${String(i+1).padStart(2,'0')}</td>
            <td>${u.nome}</td>
            <td>${u.email}</td>
            <td>${u.acesso}</td>
            <td><span class="${u.status === 'Ativo' ? 'Ativo' : 'Inativo'}" onclick="toggleUsuarioStatus(${i})">${u.status}</span></td>
            <td>
                <button class="btn-editar" onclick="abrirModalEditarUsuario(${i})"><i class="fa-solid fa-pen"></i></button>
                <button class="btn-editar" onclick="excluirUsuario(${i})"><i class="fa-solid fa-trash"></i></button>
            </td>
        </tr>`;
    });
    document.getElementById('count-usuarios').innerText = usuariosList.length;
}

function salvarUsuarios(){ localStorage.setItem(userKey, JSON.stringify(usuariosList)); }

document.getElementById('btnAddUsuario').addEventListener('click', ()=>{
    editUserIndex = -1;
    document.getElementById('modal-usuario-titulo').innerText = 'Adicionar Usuário';
    document.getElementById('usuario-nome').value = '';
    document.getElementById('usuario-email').value = '';
    document.getElementById('usuario-acesso').value = 'Administrador';
    document.getElementById('usuario-status').value = 'Ativo';
    document.getElementById('modal-usuario').style.display = 'flex';
});

document.getElementById('btnCancelarUsuario').addEventListener('click', ()=>{ document.getElementById('modal-usuario').style.display = 'none'; });

document.getElementById('btnSalvarUsuario').addEventListener('click', ()=>{
    const nome = document.getElementById('usuario-nome').value.trim();
    const email = document.getElementById('usuario-email').value.trim();
    const acesso = document.getElementById('usuario-acesso').value;
    const status = document.getElementById('usuario-status').value;
    if(!nome || !email){ alert('Preencha nome e email'); return; }

    if(editUserIndex === -1){ usuariosList.unshift({nome,email,acesso,status}); }
    else { usuariosList[editUserIndex] = {nome,email,acesso,status}; }

    salvarUsuarios(); mostrarUsuarios(); document.getElementById('modal-usuario').style.display='none';
});

function excluirUsuario(i){ if(!confirm('Confirmar exclusão?')) return; usuariosList.splice(i,1); salvarUsuarios(); mostrarUsuarios(); }

function abrirModalEditarUsuario(i){
    editUserIndex = i;
    const u = usuariosList[i];
    document.getElementById('modal-usuario-titulo').innerText='Editar Usuário';
    document.getElementById('usuario-nome').value=u.nome;
    document.getElementById('usuario-email').value=u.email;
    document.getElementById('usuario-acesso').value=u.acesso;
    document.getElementById('usuario-status').value=u.status;
    document.getElementById('modal-usuario').style.display='flex';
}

function toggleUsuarioStatus(i){
    usuariosList[i].status = usuariosList[i].status === 'Ativo' ? 'Inativo' : 'Ativo';
    salvarUsuarios();
    mostrarUsuarios();
}

mostrarUsuarios();
</script>
<?php include 'footer.php'; ?>
</body>
</html>
