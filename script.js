function mostrar(secao) {
    // Oculta todas as secções
    document.querySelectorAll('.form-section').forEach(div => div.classList.remove('active'));

    // Remove o estado ativo dos botões
    document.querySelectorAll('.menu button').forEach(btn => btn.classList.remove('active'));

    // Mostra a secção escolhida
    document.getElementById(secao).classList.add('active');

    // Ativa o botão correspondente
    event.target.classList.add('active');
}
