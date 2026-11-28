/* ===== CONFIGURAÃƒâ€¡Ãƒâ€¢ES E ESTADO GLOBAL ===== */
const capasPadrao = {
    "he-man": "imagens/he-man.png",
    "scooby-doo": "imagens/scooby-doo.png",
    "tom & jerry": "imagens/tom-e-jerry.png",
    "pica-pau": "imagens/pica-pau.png"
};

let listaOriginal = [];
let usuarioLogado = { isAdmin: false, estaAutenticado: false, nome: "", login: "" };
let videoAtual = "";
let csrfToken = "";

/* ===== 1. SISTEMA DE AUTENTICAÃƒâ€¡ÃƒÆ’O, CADASTRO E PERFIL ===== */

function abrirModalLogin() { document.getElementById("modalLogin").style.display = "block"; }
function fecharModalLogin() { 
    document.getElementById("modalLogin").style.display = "none";
    document.getElementById("formLogin").reset();
}
function abrirModalCadastro() { document.getElementById("modalCadastroUsuario").style.display = "block"; }
function fecharModalCadastro() { 
    document.getElementById("modalCadastroUsuario").style.display = "none";
    document.getElementById("formRegistro").reset();
}
function abrirModalPerfil() {
    if (!usuarioLogado.estaAutenticado) return abrirModalLogin();
    document.getElementById("edit_nome_user").value = usuarioLogado.nome;
    document.getElementById("modalPerfilUsuario").style.display = "block";
}
function fecharModalPerfil() {
    document.getElementById("modalPerfilUsuario").style.display = "none";
    document.getElementById("formEditarPerfil").reset();
}

// LOGIN
document.getElementById("formLogin").onsubmit = async (e) => {
    e.preventDefault();

    const formData = new FormData(e.target);

    try {
        const res = await fetch("api/login.php", {
            method: "POST",
            body: formData
        });

        const dados = await res.json();

        if (dados.sucesso) {
            csrfToken = dados.csrfToken || "";
            usuarioLogado.isAdmin = dados.isAdmin;
            usuarioLogado.estaAutenticado = true;
            usuarioLogado.nome = dados.nome;
            usuarioLogado.login = document.getElementById("login_user").value.trim();

            aplicarPermissoes();
            fecharModalLogin();

            document.getElementById("btnLogar").innerText = `Perfil: ${dados.nome}`;
            document.getElementById("btnSair").style.display = "block";

            renderizarCards(listaOriginal);

            mostrarNotificacao(
                dados.isAdmin
                    ? "Modo Administrador Ativado!"
                    : `Olá, ${dados.nome}!`
            );

        } else if (dados.status === "nao_encontrado") {
            if (confirm("Usuário não encontrado. Criar conta?")) {
                fecharModalLogin();
                abrirModalCadastro();
            }
        } else {
            alert(dados.erro || "Não foi possível realizar o login.");
        }

    } catch (erro) {
        console.error("Erro no processo de login:", erro);
        alert("Ocorreu um erro ao processar o login. Consulte o console para detalhes.");
    }
};
// REGISTRO E GESTÃƒÆ’O DE CONTA (Mantenha como vocÃƒÂª jÃƒÂ¡ tem...)
document.getElementById("formRegistro").onsubmit = async (e) => {
    e.preventDefault();
    const btn = document.getElementById("btnFinalizarCadastro");
    btn.innerText = "Criando conta..."; btn.disabled = true;
    const formData = new FormData(e.target);
    try {
        if (!csrfToken) {
            const sessaoRes = await fetch("api/me.php", { cache: "no-store" });
            const sessao = await sessaoRes.json();

            if (!sessaoRes.ok || !sessao.sucesso || !sessao.csrfToken) {
                throw new Error("Não foi possível obter o token de segurança.");
            }

            csrfToken = sessao.csrfToken;
        }
        const res = await fetch("api/cadastrar.php", {
            method: "POST",
            headers: {
                "X-CSRF-Token": csrfToken
            },
            body: formData
        });
        const dados = await res.json();
        if (dados.sucesso) {
            mostrarNotificacao("Conta criada! Ã¢Å“Â¨");
            fecharModalCadastro(); abrirModalLogin(); 
        } else { alert("Erro: " + dados.erro); }
    } catch (erro) { alert("Erro na conexÃƒÂ£o."); }
    finally { btn.innerText = "Finalizar Cadastro Ã°Å¸Å½Â¬"; btn.disabled = false; }
};

// ATUALIZAÃ‡ÃƒO DO PERFIL
document.getElementById("formEditarPerfil").onsubmit = async (e) => {
    e.preventDefault();

    const formulario = e.target;
    const botao = document.getElementById("btnAtualizarPerfil");
    const nome = document.getElementById("edit_nome_user").value.trim();

    if (!nome) {
        alert("Informe um nome vÃ¡lido.");
        return;
    }

    const formData = new FormData(formulario);

    botao.disabled = true;
    botao.innerText = "Salvando...";

    try {
        const resposta = await fetch("api/gestao_conta.php", {
            method: "POST",
            headers: { "X-CSRF-Token": csrfToken },
            body: formData
        });

        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {
            throw new Error(dados.erro || "NÃ£o foi possÃ­vel atualizar os dados.");
        }

        usuarioLogado.nome = dados.nome || nome;

        document.getElementById("btnLogar").innerText =
            `Perfil: ${usuarioLogado.nome}`;

        fecharModalPerfil();
        mostrarNotificacao("Dados da conta atualizados!");

    } catch (erro) {
        alert(erro.message || "Erro ao atualizar a conta.");
    } finally {
        botao.disabled = false;
        botao.innerText = "Atualizar Dados";
    }
};

// EXCLUSÃƒO DA CONTA
async function excluirMinhaConta() {
    if (!usuarioLogado.estaAutenticado) {
        alert("Sua sessÃ£o expirou. Entre novamente.");
        return;
    }

    if (!confirm("Tem certeza de que deseja excluir permanentemente sua conta?")) {
        return;
    }

    const confirmacao = prompt(
        "Para confirmar a exclusÃ£o, digite seu login:"
    );

    if (confirmacao === null) return;

    if (confirmacao.trim() !== usuarioLogado.login) {
        alert("O login informado nÃ£o corresponde Ã  sua conta.");
        return;
    }

    const formData = new FormData();
    formData.append("acao", "excluir");
    formData.append("confirmacao_login", confirmacao.trim());

    try {
        const resposta = await fetch("api/gestao_conta.php", {
            method: "POST",
            headers: { "X-CSRF-Token": csrfToken },
            body: formData
        });

        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {
            throw new Error(dados.erro || "NÃ£o foi possÃ­vel excluir a conta.");
        }

        csrfToken = "";

        usuarioLogado = {
            isAdmin: false,
            estaAutenticado: false,
            nome: "",
            login: ""
        };

        fecharModalPerfil();
        aplicarPermissoes();
        fecharVideo();

        document.getElementById("btnLogar").innerText = "Entrar";
        document.getElementById("btnSair").style.display = "none";

        renderizarCards(listaOriginal);
        mostrarNotificacao("Conta excluÃ­da com sucesso.");

    } catch (erro) {
        alert(erro.message || "Erro ao excluir a conta.");
    }
}
async function fazerLogout() {
    try {
        const resposta = await fetch("api/logout.php", {
            method: "POST",
            headers: { "X-CSRF-Token": csrfToken }
        });

        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {
            throw new Error(dados.erro || "Não foi possível encerrar a sessão.");
        }

        csrfToken = "";
        usuarioLogado = {
            isAdmin: false,
            estaAutenticado: false,
            nome: "",
            login: ""
        };

        aplicarPermissoes();
        fecharVideo();

        document.getElementById("btnLogar").innerText = "Entrar";
        document.getElementById("btnSair").style.display = "none";

        renderizarCards(listaOriginal);
        mostrarNotificacao("Sessão encerrada.");

    } catch (erro) {
        console.error("Erro no logout:", erro);
        alert("Não foi possível encerrar a sessão no servidor.");
    }
}
async function restaurarSessao() {
    try {
        const resposta = await fetch("api/me.php", {
            method: "GET",
            cache: "no-store"
        });

        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {
            return;
        }

        csrfToken = dados.csrfToken || "";

        if (!dados.autenticado) {
            return;
        }

        csrfToken = dados.csrfToken || "";
        usuarioLogado = {
            isAdmin: dados.usuario.isAdmin,
            estaAutenticado: true,
            nome: dados.usuario.nome,
            login: dados.usuario.login
        };

        aplicarPermissoes();

        document.getElementById("btnLogar").innerText =
            `Perfil: ${dados.usuario.nome}`;

        document.getElementById("btnSair").style.display = "block";

        renderizarCards(listaOriginal);

    } catch (erro) {
        console.error("Erro ao restaurar sessÃƒÂ£o:", erro);
    }
}

function aplicarPermissoes() {
    document.body.classList.toggle("is-admin", usuarioLogado.isAdmin);
}

/* ===== 2. CARREGAMENTO E RENDERIZAÃƒâ€¡ÃƒÆ’O ===== */

async function carregarDesenhos() {
    try {
        const resposta = await fetch("api/desenhos.php");
        listaOriginal = await resposta.json(); 
        renderizarCards(listaOriginal);
        aplicarPermissoes();
        if (listaOriginal.length > 0) atualizarBannerDinamico(listaOriginal[Math.floor(Math.random() * listaOriginal.length)]);
    } catch (erro) { console.error("Erro ao carregar desenhos:", erro); }
}

function renderizarCards(desenhos) {
    const mainContainer = document.getElementById("secoes-decadas");
    mainContainer.innerHTML = "";
    if (desenhos.length === 0) {
        mainContainer.innerHTML = "<p style='text-align:center; padding: 20px;'>Nenhum desenho encontrado.</p>";
        return;
    }
    const grupos = {};
    desenhos.forEach(d => {
        const decada = Math.floor(parseInt(d.ano_lancamento) / 10) * 10;
        const titulo = `Anos ${decada}`;
        if (!grupos[titulo]) grupos[titulo] = [];
        grupos[titulo].push(d);
    });
    Object.keys(grupos).sort().reverse().forEach(decada => {
        const h2 = document.createElement("h2");
        h2.className = "categoria"; h2.innerText = decada;
        mainContainer.appendChild(h2);
        const section = document.createElement("section");
        section.className = "linha";
        grupos[decada].forEach(d => section.appendChild(criarCard(d)));
        mainContainer.appendChild(section);
    });
}

function observarEntradaCard(card) {
    card.classList.add("card-reveal");

    if (!("IntersectionObserver" in window)) {
        card.classList.add("card-visible");
        return;
    }

    if (!window.observadorEntradaCards) {
        window.observadorEntradaCards = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("card-visible");
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: "0px 0px -40px 0px"
        });
    }

    window.observadorEntradaCards.observe(card);
}
function criarCard(d) {
    const nomeNorm = d.nome.toLowerCase().trim();
    let capa = d.imagem ? (d.imagem.startsWith("http") ? d.imagem : `imagens/${d.imagem}`) : (capasPadrao[nomeNorm] || `https://picsum.photos/seed/${d.id_desenho}/300/450`);
    const card = document.createElement("div");
    card.className = "card";
    card.innerHTML = `
        <img src="${capa}" alt="${d.nome}" loading="lazy">
        <div class="info">
            <h3>${d.nome}</h3>
            <p>${d.ano_lancamento}</p>
            <div class="acoes admin-only">
                <button onclick="event.stopPropagation(); prepararEdicao(${d.id_desenho})">&#9998;</button>
                <button onclick="event.stopPropagation(); excluirDesenho(${d.id_desenho})">&#128465;</button>
            </div>
        </div>
    `;
    card.onclick = () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
        atualizarBannerDinamico(d);

    };
    observarEntradaCard(card);
    return card;
}

/* ===== 3. PLAYER E BANNER ===== */

function atualizarBannerDinamico(d) {
    const banner = document.getElementById("banner");
    fecharVideo();
    let capa = d.imagem ? (d.imagem.startsWith("http") ? d.imagem : `imagens/${d.imagem}`) : `https://picsum.photos/seed/${d.id_desenho}/800/450`;
    banner.style.backgroundImage = `linear-gradient(to top, #141414, transparent), url(${capa})`;
    document.getElementById("banner-titulo").innerText = d.nome;
    document.getElementById("banner-desc").innerText = d.descricao || "Sem descriÃƒÂ§ÃƒÂ£o disponÃƒÂ­vel.";
    videoAtual = d.video_url || "";
    document.getElementById("btnAssistir").style.display = videoAtual ? "block" : "none";
}

function iniciarVideo() {
    if (!usuarioLogado.estaAutenticado) {
        mostrarNotificacao("Acesso VIP necessario!");
        abrirModalLogin();
        return;
    }

    if (!videoAtual) return;

    // Garante que o player e o botao de fechar fiquem visiveis.
    window.scrollTo({ top: 0, behavior: "smooth" });

    const playerContainer = document.getElementById("player-container");
    document.getElementById("banner-info").style.display = "none";
    playerContainer.style.display = "block";

    let htmlPlayer = `
        <button id="btnFecharVideo" onclick="fecharVideo()"
            style="position:absolute;top:20px;right:20px;z-index:100;
            background:rgba(0,0,0,0.5);color:white;border:2px solid white;
            width:40px;height:40px;border-radius:50%;cursor:pointer;font-size:20px;">
            X
        </button>
        <div id="playerLoading" class="player-loading">
            <div class="player-spinner"></div>
            <span>Preparando sua sessao...</span>
        </div>
    `;

    if (videoAtual.includes("youtube.com") || videoAtual.includes("youtu.be")) {
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
        const match = videoAtual.match(regExp);
        const idVideo = (match && match[2].length === 11) ? match[2] : null;

        if (!idVideo) {
            playerContainer.innerHTML = htmlPlayer;
            const loading = document.getElementById("playerLoading");
            loading.classList.add("error");
            loading.querySelector("span").innerText = "URL do YouTube invalida.";
            return;
        }

        htmlPlayer += `
            <iframe
                width="100%"
                height="100%"
                src="https://www.youtube.com/embed/${idVideo}?autoplay=1"
                frameborder="0"
                allow="autoplay; encrypted-media"
                allowfullscreen
                onload="window.finalizarCarregamentoPlayer()">
            </iframe>
        `;

        playerContainer.innerHTML = htmlPlayer;

        window.finalizarCarregamentoPlayer = function() {
            const loading = document.getElementById("playerLoading");
            if (loading) loading.remove();
        };

        window.playerLoadingTimeout = setTimeout(() => {
            const loading = document.getElementById("playerLoading");
            if (loading) {
                loading.classList.add("error");
                loading.querySelector("span").innerText =
                    "O video esta demorando para responder. Verifique sua conexao.";
            }
        }, 12000);

    } else {
        htmlPlayer += `
            <video id="videoPrincipal" width="100%" height="100%" controls autoplay>
                <source src="${videoAtual}" type="video/mp4">
                Seu navegador nao suporta a reproducao deste video.
            </video>
        `;

        playerContainer.innerHTML = htmlPlayer;

        const video = document.getElementById("videoPrincipal");
        const loading = document.getElementById("playerLoading");

        video.addEventListener("canplay", () => {
            if (loading) loading.remove();
        }, { once: true });

        video.addEventListener("error", () => {
            if (loading) {
                loading.classList.add("error");
                loading.querySelector("span").innerText =
                    "Nao foi possivel carregar o video. Tente novamente.";
            }
        }, { once: true });
    }
}

function fecharVideo() {
    if (window.playerLoadingTimeout) {
        clearTimeout(window.playerLoadingTimeout);
        window.playerLoadingTimeout = null;
    }

    window.finalizarCarregamentoPlayer = null;

    const pc = document.getElementById("player-container");
    pc.innerHTML = "";
    pc.style.display = "none";

    document.getElementById("banner-info").style.display = "block";
}
/* ===== 4. GESTÃƒÆ’O (CRUD) - ADICIONADO E CORRIGIDO ===== */

function abrirModal() {
    if(!usuarioLogado.isAdmin) return alert("Acesso restrito.");
    document.getElementById("modal-titulo").innerText = "Adicionar Desenho";
    document.getElementById("edit_id").value = "";
    document.getElementById("modalCadastro").style.display = "block";
}

function fecharModal() {
    document.getElementById("modalCadastro").style.display = "none";
    document.getElementById("formDesenho").reset();
    document.getElementById("container-preview").style.display = "none";
}

// BUSCA OS DADOS E PREENCHE O MODAL
function prepararEdicao(id) {
    const desenho = listaOriginal.find(d => d.id_desenho == id);
    if (!desenho) return;

    document.getElementById("modal-titulo").innerText = "Editar Desenho";
    document.getElementById("edit_id").value = desenho.id_desenho;
    document.getElementById("nome").value = desenho.nome;
    document.getElementById("ano").value = desenho.ano_lancamento;
    document.getElementById("descricao").value = desenho.descricao || "";
    document.getElementById("video_url").value = desenho.video_url || "";
    
    if (desenho.imagem) {
        document.getElementById("img-preview").src = desenho.imagem.startsWith("http") ? desenho.imagem : `imagens/${desenho.imagem}`;
        document.getElementById("container-preview").style.display = "block";
    }
    document.getElementById("modalCadastro").style.display = "block";
}

// SALVAR (CADASTRO OU EDIÃƒâ€¡ÃƒÆ’O)
document.getElementById("formDesenho").onsubmit = async (e) => {
    e.preventDefault();
    const idEdicao = document.getElementById("edit_id").value;
    const formData = new FormData(e.target);
    if(idEdicao) formData.set("id", idEdicao);

    const url = idEdicao ? "api/editar_desenho.php" : "api/cadastrar_desenho.php";
    
    try {
        const res = await fetch(url, {
            method: "POST",
            headers: { "X-CSRF-Token": csrfToken },
            body: formData
        });
        const dados = await res.json();
        if (dados.sucesso) {
            mostrarNotificacao("Sucesso!");
            fecharModal(); carregarDesenhos();
        } else { alert("Erro: " + dados.erro); }
    } catch (erro) { alert("Erro na conexÃƒÂ£o."); }
};

// EXCLUIR
async function excluirDesenho(id) {
    if (!confirm("Excluir este desenho permanentemente?")) return;
    const formData = new FormData();
    formData.append("id", id);
    try {
        const res = await fetch("api/excluir_desenho.php", {
            method: "POST",
            headers: { "X-CSRF-Token": csrfToken },
            body: formData
        });
        const dados = await res.json();
        if (dados.sucesso) {
            mostrarNotificacao("Removido!");
            carregarDesenhos();
        } else { alert(dados.erro); }
    } catch (erro) { alert("Erro ao excluir."); }
}

/* ===== UTILITÃƒÂRIOS ===== */

function filtrarDesenhos() {
    const termo = document.getElementById("inputBusca").value.toLowerCase().trim();

    const filtrados = listaOriginal.filter(d =>
        d.nome.toLowerCase().includes(termo) ||
        (d.descricao && d.descricao.toLowerCase().includes(termo))
    );

    renderizarCards(filtrados);
}

function selecionarResultadoBusca() {
    const termo = document.getElementById("inputBusca").value.toLowerCase().trim();

    if (!termo) {
        mostrarNotificacao("Digite o nome de um desenho para pesquisar.");
        return;
    }

    const resultados = listaOriginal.filter(d =>
        d.nome.toLowerCase().includes(termo) ||
        (d.descricao && d.descricao.toLowerCase().includes(termo))
    );

    if (resultados.length === 0) {
        mostrarNotificacao("Nenhum desenho encontrado.");
        return;
    }

    const escolhido = resultados.find(d => d.nome.toLowerCase().trim() === termo)
        || resultados.find(d => d.nome.toLowerCase().includes(termo))
        || resultados[0];

    renderizarCards([escolhido]);
    atualizarBannerDinamico(escolhido);
    window.scrollTo({ top: 0, behavior: "smooth" });
}
function assistirAlgoAleatorio() {
    const termo = document.getElementById("inputBusca").value.toLowerCase().trim();

    const disponiveis = listaOriginal.filter(d =>
        d.nome.toLowerCase().includes(termo) ||
        (d.descricao && d.descricao.toLowerCase().includes(termo))
    );

    if (disponiveis.length === 0) {
        mostrarNotificacao("Nenhum desenho disponível para sortear.");
        return;
    }

    const indice = Math.floor(Math.random() * disponiveis.length);
    const escolhido = disponiveis[indice];

    window.scrollTo({ top: 0, behavior: "smooth" });
    atualizarBannerDinamico(escolhido);
    mostrarNotificacao("Surpresa: " + escolhido.nome);
}
function mostrarNotificacao(msg) {
    const toast = document.getElementById("toast");
    toast.innerText = msg; toast.style.display = "block";
    setTimeout(() => { toast.style.display = "none"; }, 3000);
}

window.onclick = (e) => { 
    if (e.target.className === "modal") {
        fecharModal(); fecharModalLogin(); fecharModalCadastro(); fecharModalPerfil();
    }
};

carregarDesenhos();
restaurarSessao();
