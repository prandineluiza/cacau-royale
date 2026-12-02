(() => {
    const chaveCarrinho = 'cacauRoyaleCarrinho';
    const lerCarrinho = () => {
        try {
            const itens = JSON.parse(localStorage.getItem(chaveCarrinho) || '[]');
            return Array.isArray(itens) ? itens : [];
        } catch {
            return [];
        }
    };
    const gravarCarrinho = (itens) => localStorage.setItem(chaveCarrinho, JSON.stringify(itens));
    const moeda = (valor) => new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(valor);
    let freteCalculado = false;
    let cupomAtivo = false;

    document.addEventListener('click', (evento) => {
        if (!(evento.target instanceof Element)) return;
        const botao = evento.target.closest('[data-cart-product]');
        if (!botao || botao.disabled) return;

        const codigo = botao.dataset.code;
        if (!codigo) return;
        if (!botao.dataset.conteudoOriginal) botao.dataset.conteudoOriginal = botao.innerHTML;
        const carrinho = lerCarrinho();
        const existente = carrinho.find((item) => item.codigo === codigo);
        if (existente && existente.quantidade >= 99) {
            botao.textContent = 'Limite de 99 itens';
            window.setTimeout(() => {
                botao.innerHTML = botao.dataset.conteudoOriginal;
            }, 1100);
            return;
        }
        if (existente) {
            existente.quantidade += 1;
        } else {
            carrinho.push({
                codigo,
                nome: botao.dataset.name || 'Chocolate Royale',
                preco: Number(botao.dataset.price) || 0,
                imagem: botao.dataset.image || 'imagens/choco-1.png',
                quantidade: 1
            });
        }
        gravarCarrinho(carrinho);
        botao.setAttribute('aria-live', 'polite');
        botao.classList.add('adicionado-carrinho');
        botao.textContent = 'Adicionado ao carrinho ✓';
        window.setTimeout(() => {
            botao.innerHTML = botao.dataset.conteudoOriginal;
            botao.classList.remove('adicionado-carrinho');
        }, 1100);
        document.dispatchEvent(new Event('carrinho-atualizado'));
    });

    const lista = document.getElementById('itens-carrinho');
    if (!lista) return;

    const elementoVazio = document.getElementById('estado-vazio');
    const quantidadeElement = document.getElementById('quantidade-itens');
    const subtotalElement = document.getElementById('subtotal-carrinho');
    const freteElement = document.getElementById('frete-carrinho');
    const totalElement = document.getElementById('total-carrinho');
    const descontoElement = document.getElementById('desconto-carrinho');
    const linhaDesconto = document.getElementById('linha-desconto');
    const progressoElement = document.querySelector('.progresso');
    const freteTexto = document.getElementById('texto-frete');
    const mensagem = document.getElementById('mensagem-carrinho');
    const botaoFrete = document.getElementById('calcular-frete');
    const entradaCep = document.getElementById('cep-entrega');
    const entradaCupom = document.getElementById('codigo-cupom');
    const botaoCupom = document.getElementById('aplicar-cupom');
    const botaoFinalizar = document.getElementById('finalizar-compra');
    const botaoLimparCarrinho = document.getElementById('limpar-carrinho');
    const tipoRecebimento = document.getElementById('tipo-recebimento');
    const momentoPagamento = document.getElementById('momento-pagamento');
    const camposEntrega = document.getElementById('campos-entrega');

    const avisar = (texto, erro = false) => {
        if (!mensagem) return;
        mensagem.textContent = texto;
        mensagem.classList.toggle('erro', erro);
        mensagem.hidden = !texto;
    };

    function renderizar() {
        const carrinho = lerCarrinho();
        lista.replaceChildren();
        const vazio = carrinho.length === 0;
        if (elementoVazio) elementoVazio.hidden = !vazio;
        if (botaoLimparCarrinho) botaoLimparCarrinho.hidden = vazio;
        const totalUnidades = carrinho.reduce((soma, item) => soma + item.quantidade, 0);
        const subtotal = carrinho.reduce((soma, item) => soma + item.preco * item.quantidade, 0);
        const freteGratis = subtotal >= 249;
        const frete = freteGratis ? 0 : (freteCalculado ? 15 : null);
        const desconto = cupomAtivo ? subtotal * 0.1 : 0;
        const total = subtotal + (frete || 0) - desconto;

        carrinho.forEach((item) => {
            const linha = document.createElement('article');
            linha.className = 'item-carrinho';
            const imagem = document.createElement('img');
            imagem.src = item.imagem;
            imagem.alt = item.nome;
            imagem.loading = 'lazy';
            const detalhes = document.createElement('div');
            detalhes.className = 'detalhes-item';
            const nome = document.createElement('h3');
            nome.textContent = item.nome;
            const codigo = document.createElement('p');
            codigo.textContent = item.codigo;
            const preco = document.createElement('strong');
            preco.textContent = moeda(item.preco * item.quantidade);
            detalhes.append(nome, codigo, preco);

            const controles = document.createElement('div');
            controles.className = 'quantidade-item';
            const menos = document.createElement('button');
            menos.type = 'button'; menos.textContent = '−'; menos.setAttribute('aria-label', `Diminuir ${item.nome}`);
            menos.addEventListener('click', () => alterarQuantidade(item.codigo, -1));
            const quantidade = document.createElement('span'); quantidade.textContent = item.quantidade;
            const mais = document.createElement('button');
            mais.type = 'button'; mais.textContent = '+'; mais.setAttribute('aria-label', `Aumentar ${item.nome}`);
            mais.addEventListener('click', () => alterarQuantidade(item.codigo, 1));
            const remover = document.createElement('button');
            remover.type = 'button'; remover.className = 'remover-item'; remover.textContent = 'Remover';
            remover.setAttribute('aria-label', `Remover ${item.nome} do carrinho`);
            remover.addEventListener('click', () => removerItem(item.codigo));
            controles.append(menos, quantidade, mais, remover);
            linha.append(imagem, detalhes, controles);
            lista.append(linha);
        });

        if (quantidadeElement) quantidadeElement.textContent = `${totalUnidades} ${totalUnidades === 1 ? 'item selecionado' : 'itens selecionados'}`;
        if (subtotalElement) subtotalElement.textContent = moeda(subtotal);
        if (freteElement) freteElement.textContent = freteGratis ? 'Grátis' : (frete === null ? 'A calcular' : moeda(frete));
        if (totalElement) totalElement.textContent = moeda(Math.max(0, total));
        if (descontoElement) descontoElement.textContent = moeda(desconto);
        if (linhaDesconto) linhaDesconto.hidden = desconto <= 0;
        if (freteTexto) {
            if (tipoRecebimento?.value === 'retirada') {
                freteTexto.textContent = 'Retirada na loja sem custo de frete.';
            } else {
                freteTexto.textContent = freteGratis ? 'Você ganhou frete grátis!' : `Faltam ${moeda(Math.max(0, 249 - subtotal))} para ganhar frete grátis.`;
            }
        }
        if (progressoElement) progressoElement.style.width = `${Math.min(100, (subtotal / 249) * 100)}%`;
        if (botaoFinalizar) botaoFinalizar.disabled = vazio;
        if (freteElement && tipoRecebimento?.value === 'retirada') freteElement.textContent = 'Retirada grátis';
    }

    function alterarQuantidade(codigo, delta) {
        const carrinho = lerCarrinho();
        const item = carrinho.find((produto) => produto.codigo === codigo);
        if (!item) return;
        item.quantidade = Math.max(1, Math.min(99, item.quantidade + delta));
        gravarCarrinho(carrinho);
        renderizar();
    }

    function removerItem(codigo) {
        const itensRestantes = lerCarrinho().filter((item) => item.codigo !== codigo);
        gravarCarrinho(itensRestantes);
        if (itensRestantes.length === 0) {
            freteCalculado = false;
            cupomAtivo = false;
        }
        renderizar();
    }

    botaoLimparCarrinho?.addEventListener('click', () => {
        gravarCarrinho([]);
        freteCalculado = false;
        cupomAtivo = false;
        avisar('O carrinho foi esvaziado.');
        renderizar();
    });

    botaoFrete?.addEventListener('click', () => {
        const cep = (entradaCep?.value || '').replace(/\D/g, '');
        if (cep.length !== 8) {
            freteCalculado = false;
            renderizar();
            avisar('Digite um CEP válido com 8 números.', true);
            entradaCep?.focus();
            return;
        }
        freteCalculado = true;
        avisar('Entrega estimada calculada. O frete padrão é R$ 15,00; acima de R$ 249,00 é grátis.');
        renderizar();
    });

    entradaCep?.addEventListener('input', () => {
        if (!freteCalculado) return;
        freteCalculado = false;
        renderizar();
        avisar('O CEP foi alterado. Calcule a entrega novamente.', true);
    });

    function atualizarRecebimento() {
        const retirada = tipoRecebimento?.value === 'retirada';
        if (camposEntrega) camposEntrega.hidden = retirada;
        if (entradaCep) {
            entradaCep.required = !retirada;
            entradaCep.disabled = retirada;
        }
        if (botaoFrete) botaoFrete.disabled = retirada;
        if (momentoPagamento) {
            momentoPagamento.value = '';
            Array.from(momentoPagamento.options).forEach((opcao) => {
                if (opcao.value) opcao.disabled = opcao.value !== (retirada ? 'na_retirada' : 'na_entrega');
            });
        }
        freteCalculado = false;
        avisar('');
        renderizar();
    }

    tipoRecebimento?.addEventListener('change', atualizarRecebimento);

    botaoCupom?.addEventListener('click', () => {
        const cupom = (entradaCupom?.value || '').trim().toUpperCase();
        if (cupom === 'ROYAL10') {
            cupomAtivo = true;
            avisar('Cupom ROYAL10 aplicado: 10% de desconto.');
        } else {
            cupomAtivo = false;
            avisar(cupom ? 'Cupom não encontrado.' : 'Digite um cupom para aplicar.', true);
        }
        renderizar();
    });

    botaoFinalizar?.addEventListener('click', async () => {
        const carrinho = lerCarrinho();
        if (!carrinho.length) return;
        const tipoEntrega = tipoRecebimento?.value || 'entrega';
        const momentoPagamentoEscolhido = momentoPagamento?.value || '';
        const momentoPagamentoEsperado = tipoEntrega === 'retirada' ? 'na_retirada' : 'na_entrega';
        const cep = (entradaCep?.value || '').replace(/\D/g, '');
        const subtotal = carrinho.reduce((soma, item) => soma + item.preco * item.quantidade, 0);
        if (tipoEntrega === 'entrega' && cep.length !== 8) {
            freteCalculado = false;
            renderizar();
            avisar('Informe um CEP válido com 8 números para receber o pedido.', true);
            entradaCep?.focus();
            return;
        }
        if (tipoEntrega === 'entrega' && !freteCalculado) {
            avisar('Calcule a entrega para este CEP antes de finalizar o pedido.', true);
            entradaCep?.focus();
            return;
        }
        if (momentoPagamentoEscolhido !== momentoPagamentoEsperado) {
            avisar(tipoEntrega === 'retirada'
                ? 'Selecione o pagamento na retirada para continuar.'
                : 'Selecione o pagamento na entrega para continuar.', true);
            momentoPagamento?.focus();
            return;
        }
        botaoFinalizar.disabled = true;
        if (tipoRecebimento) tipoRecebimento.disabled = true;
        if (momentoPagamento) momentoPagamento.disabled = true;
        if (entradaCep) entradaCep.disabled = true;
        if (botaoFrete) botaoFrete.disabled = true;
        try {
            const resposta = await fetch('finalizar-compra.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({
                    itens: carrinho.map(({ codigo, quantidade }) => ({ codigo, quantidade })),
                    tipo_entrega: tipoEntrega,
                    momento_pagamento: momentoPagamentoEscolhido,
                    cep: tipoEntrega === 'entrega' ? cep : '',
                    cupom: cupomAtivo ? 'ROYAL10' : '',
                    pagamento: document.getElementById('forma-pagamento')?.value || 'Pix'
                })
            });
            const resultado = await resposta.json();
            if (resposta.status === 401) {
                window.location.href = 'login.php?redirect=carrinho-item.html';
                return;
            }
            if (!resposta.ok || !resultado.ok) throw new Error(resultado.mensagem || 'Não foi possível finalizar o pedido.');
            localStorage.removeItem(chaveCarrinho);
            freteCalculado = false;
            cupomAtivo = false;
            const textoRecebimento = tipoEntrega === 'retirada'
                ? 'Retirada na loja selecionada'
                : `Entrega para o CEP ${cep}`;
            const textoMomentoPagamento = tipoEntrega === 'retirada' ? 'Pagamento na retirada' : 'Pagamento na entrega';
            avisar(`Pedido #CR-${String(resultado.pedido).padStart(6, '0')} registrado. ${textoRecebimento}. ${textoMomentoPagamento}. Total confirmado: ${moeda(Number(resultado.total))}. Aguardando confirmação do pagamento.`);
            renderizar();
        } catch (erro) {
            avisar(erro.message, true);
        } finally {
            if (tipoRecebimento) tipoRecebimento.disabled = false;
            if (momentoPagamento) momentoPagamento.disabled = false;
            if (entradaCep) entradaCep.disabled = tipoRecebimento?.value === 'retirada';
            if (botaoFrete) botaoFrete.disabled = tipoRecebimento?.value === 'retirada';
            botaoFinalizar.disabled = lerCarrinho().length === 0;
        }
    });

    document.addEventListener('carrinho-atualizado', renderizar);
    window.addEventListener('storage', renderizar);
    atualizarRecebimento();
    renderizar();
})();