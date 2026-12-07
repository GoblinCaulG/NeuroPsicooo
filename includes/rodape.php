    </main>

    <footer class="rodape">
        <div class="rodape-conteudo">
            <div class="rodape-valores">
                <div class="valor">
                    <img src="icons/AtendimentoHumanizadoEticaparaConduzir.png" alt="Ética" width="28">
                    <p><b>ÉTICA</b><br>para conduzir</p>
                </div>
                <div class="valor">
                    <img src="icons/CienciaParaCompreender.png" alt="Ciência" width="28">
                    <p><b>CIÊNCIA</b><br>para compreender</p>
                </div>
                <div class="valor">
                    <img src="icons/AmorParaTransformar.png" alt="Amor" width="28">
                    <p><b>AMOR</b><br>para transformar</p>
                </div>
            </div>
            <div class="rodape-frase">
                <p>"Aprender é viver novas possibilidades."</p>
            </div>
        </div>

        <div class="rodape-info">
            <p>📍 <?= e($config['endereco']) ?>, <?= e($config['cidade']) ?></p>
            <p>📞 <?= e($config['telefone']) ?> &nbsp;·&nbsp; ✉️ <?= e($config['email']) ?></p>
            <p>🕘 <?= e($config['horario']) ?></p>
        </div>

        <p class="rodape-copy">© <?= date('Y') ?> Brenda Ferreira - Neuropsicopedagoga · Desenvolvido por Carlos Sales</p>
    </footer>

    <a class="whatsapp" href="https://wa.me/<?= e($config['whatsapp']) ?>" target="_blank" title="Fale no WhatsApp">
        <svg viewBox="0 0 32 32" width="28" height="28" fill="#fff" aria-hidden="true">
            <path d="M16 3C8.8 3 3 8.7 3 15.8c0 2.5.7 4.9 2 7L3 29l6.4-2c2 1.1 4.3 1.7 6.6 1.7 7.2 0 13-5.7 13-12.8S23.2 3 16 3zm0 23.4c-2.1 0-4.1-.6-5.9-1.6l-.4-.3-3.8 1.2 1.2-3.7-.3-.4c-1.2-1.8-1.8-3.8-1.8-5.9C5 9.9 10 5.1 16 5.1s11 4.8 11 10.7-5 10.6-11 10.6zm6-7.9c-.3-.2-2-1-2.3-1.1-.3-.1-.5-.2-.8.2-.2.3-.9 1.1-1.1 1.3-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.7-1.6-1-.9-1.7-2-1.9-2.3-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.3.3-.6.1-.2 0-.4 0-.6l-1-2.5c-.3-.7-.6-.6-.8-.6h-.7c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.8s1.2 3.2 1.4 3.5c.2.2 2.4 3.6 5.8 5 .8.4 1.4.6 1.9.7.8.3 1.6.2 2.2.1.7-.1 2-.8 2.3-1.6.3-.8.3-1.4.2-1.6-.1-.1-.3-.2-.6-.3z"/>
        </svg>
    </a>

    <script src="js/script.js?v=<?= filemtime(__DIR__ . '/../js/script.js') ?>"></script>
</body>

</html>
