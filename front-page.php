<?php get_header(); // Inclui o header.php ?>

        <section class="container">
            <h2>Do Digital ao Real em 4 Passos</h2>
            <div class="how-it-works">
                <div class="step-card">
                    <div class="number">1</div>
                    <h3>Contato e Ideia</h3>
                    <p>Clique no botão de chat e envie seu arquivo STL ou sua ideia. Tudo acontece na conversa, de forma rápida e pessoal.</p>
                </div>
                <div class="step-card">
                    <div class="number">2</div>
                    <h3>Orçamento Rápido</h3>
                    <p>Analisamos seu projeto e enviamos um orçamento transparente. Sem custos escondidos, sem burocracia.</p>
                </div>
                <div class="step-card">
                    <div class="number">3</div>
                    <h3>Impressão 8K e Cura</h3>
                    <p>Com o projeto aprovado, sua peça ganha vida com resolução 8K e passa pelo processo de cura profissional.</p>
                </div>
                <div class="step-card">
                    <div class="number">4</div>
                    <h3>Envio para Todo o Brasil</h3>
                    <p>Sua peça é embalada com o máximo cuidado e enviada para o seu endereço em qualquer lugar do Brasil.</p>
                </div>
            </div>
        </section>

        <section class="container diferenciais">
            <h2>Qualidade que você não apenas vê, mas sente.</h2>
            <div class="diferenciais-grid">
                <div class="diferenciais-text">
                    <h3>Tecnologia de Ponta: Resolução 8K</h3>
                    <p>Utilizamos a Creality Halot Mage Pro 8k. Isso significa detalhes extremos, superfícies mais lisas e uma fidelidade absurda ao seu modelo 3D. Perfeito para miniaturas, protótipos e peças complexas.</p>
                    <div class="diferenciais-visual-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/halot-mage-pro-8k.webp" alt="Impressora 3D Creality Halot Mage Pro 8k da Utilitex">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/resolucao-exemplo.webp" alt="Exemplo da qualidade de impressão 8K em resina">
                    </div>
                    <br>
                    <h3>Negociação Direta e Humana</h3>
                    <p>Chega de formulários complexos. Aqui, você conversa diretamente conosco via chat para tirar dúvidas, ajustar detalhes e fechar o seu projeto. Simples assim.</p>
                </div>
            </div>
        </section>

        <section class="container">
              <h2>Nossos Serviços</h2>
              <div class="services-grid">
                   <div class="service-card">
                        <h3>Impressão por Demanda</h3>
                        <p>Você já tem seu arquivo <strong>.STL</strong> pronto? Ótimo! Este é o nosso serviço principal. Você nos envia o arquivo, nós imprimimos, curamos e enviamos.</p>
                        <p>O valor é calculado com base no tempo de impressão e na quantidade de resina.</p>
                   </div>
                   <div class="service-card">
                        <h3>Serviços Adicionais (Taxa Extra)</h3>
                        <p>Precisa de uma ajuda com o arquivo? Deixe o trabalho técnico conosco.</p>
                        <ul>
                             <li>Busca e Curadoria de Arquivos</li>
                             <li>Otimização e Perfuração (Hollow)</li>
                             <li>Fatiamento e Suportes Inteligentes</li>
                        </ul>
                        <small>O valor adicional dependerá da complexidade do trabalho.</small>
                   </div>
              </div>
        </section>

        <section class="container">
            <h2>Perguntas Frequentes</h2>
            <div class="faq-container">
                <div class="faq-item">
                    <button class="faq-question">Vocês pintam as peças?</button>
                    <div class="faq-answer">
                        <p>No momento, nosso foco é 100% na impressão e cura de alta qualidade. Não oferecemos serviços de pintura, entregando a peça pronta para você mesmo customizar!</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">Qual o formato de arquivo que devo enviar?</button>
                    <div class="faq-answer">
                        <p>O ideal é o formato .STL, que é o padrão para impressão 3D. Se tiver outro formato, nos chame no chat que avaliamos a possibilidade de conversão.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">Como o preço é calculado?</button>
                    <div class="faq-answer">
                        <p>O valor se baseia principalmente no volume de resina utilizado (em ml) e no tempo total que a impressora levará para criar sua peça. Serviços adicionais como modelagem ou otimização são cotados à parte.</p>
                    </div>
                </div>
                 <div class="faq-item">
                    <button class="faq-question">Para onde vocês enviam?</button>
                    <div class="faq-answer">
                        <p>Para todo o território brasileiro através dos Correios ou transportadora, com embalagem segura para garantir a integridade da sua peça.</p>
                    </div>
                </div>
            </div>
        </section>

<?php get_footer(); // Inclui o footer.php ?>