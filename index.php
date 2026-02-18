<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaaS de Gerar PIX</title>
    <meta name="description" content="Sistema de geração de PIX dinâmico">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            line-height: 1.6;
        }
        
        .container {
            max-width: 480px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        /* Header */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .logo {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }
        
        .subtitle {
            font-size: 0.95rem;
            color: #64748b;
        }
        
        /* Card */
        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
        }
        
        /* Form */
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 16px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            color: #1f2937;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.2s ease;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #6366f1;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .form-input::placeholder {
            color: #9ca3af;
        }
        
        /* Input com prefixo */
        .input-wrapper {
            position: relative;
        }
        
        .input-prefix {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-weight: 500;
        }
        
        .input-with-prefix {
            padding-left: 50px;
        }
        
        /* Toggle de Tipo de Documento */
        .document-toggle {
            display: flex;
            background: #f3f4f6;
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 12px;
        }
        
        .toggle-option {
            flex: 1;
            padding: 10px 16px;
            text-align: center;
            font-size: 0.875rem;
            font-weight: 500;
            color: #6b7280;
            background: transparent;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .toggle-option.active {
            background: #ffffff;
            color: #6366f1;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .toggle-option:hover:not(.active) {
            color: #374151;
        }
        
        /* Botão */
        .btn-primary {
            width: 100%;
            padding: 16px 24px;
            background: #6366f1;
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-primary:hover {
            background: #4f46e5;
        }
        
        .btn-primary:disabled {
            background: #c7d2fe;
            cursor: not-allowed;
        }
        
        /* Loading */
        .loading {
            display: none;
            text-align: center;
            padding: 24px;
        }
        
        .loading.active {
            display: block;
        }
        
        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #e5e7eb;
            border-top-color: #6366f1;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 16px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .loading-text {
            color: #6b7280;
            font-size: 0.95rem;
        }
        
        /* Resultado */
        .result {
            display: none;
            margin-top: 32px;
        }
        
        .result.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .result-header {
            text-align: center;
            margin-bottom: 24px;
        }
        
        .result-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #ecfdf5;
            color: #059669;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 20px;
            margin-bottom: 12px;
        }
        
        .result-value {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
        }
        
        /* QR Code */
        .qrcode-container {
            text-align: center;
            margin: 24px 0;
            padding: 24px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }
        
        .qrcode-container img {
            max-width: 220px;
            width: 100%;
            height: auto;
            border-radius: 8px;
        }
        
        /* Código Copia e Cola */
        .pix-code-container {
            margin: 24px 0;
        }
        
        .pix-code-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }
        
        .pix-code {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px 16px;
            word-break: break-all;
            font-size: 0.75rem;
            color: #6b7280;
            max-height: 80px;
            overflow-y: auto;
            font-family: 'SF Mono', 'Monaco', 'Inconsolata', monospace;
        }
        
        /* Botão Copiar */
        .btn-secondary {
            width: 100%;
            padding: 14px 20px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            color: #374151;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 12px;
        }
        
        .btn-secondary:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }
        
        .btn-secondary.copied {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #059669;
        }
        
        /* Info da transação */
        .transaction-info {
            margin-top: 20px;
            padding: 16px;
            background: #f9fafb;
            border-radius: 10px;
            font-size: 0.875rem;
        }
        
        .transaction-info p {
            display: flex;
            justify-content: space-between;
            margin: 6px 0;
            color: #6b7280;
        }
        
        .transaction-info span {
            color: #374151;
            font-weight: 500;
        }
        
        /* Botão Novo PIX */
        .btn-outline {
            width: 100%;
            padding: 14px 20px;
            background: transparent;
            border: 1px solid #6366f1;
            border-radius: 10px;
            color: #6366f1;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 12px;
        }
        
        .btn-outline:hover {
            background: #eef2ff;
        }
        
        /* Erro */
        .error {
            display: none;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 14px 16px;
            margin-top: 20px;
            color: #dc2626;
            font-size: 0.9rem;
        }
        
        .error.active {
            display: block;
            animation: shake 0.4s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 0.8rem;
            color: #9ca3af;
        }
        
        .footer a {
            color: #6366f1;
            text-decoration: none;
        }
        
        .footer a:hover {
            text-decoration: underline;
        }
        
        /* Responsivo */
        @media (max-width: 480px) {
            .container {
                padding: 24px 16px;
            }
            
            .card {
                padding: 24px;
            }
            
            .result-value {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <h1 class="logo">SaaS de Gerar PIX</h1>
            <p class="subtitle">Gere cobranças PIX de forma rápida e segura</p>
        </header>
        
        <!-- Card Principal -->
        <div class="card">
            <!-- Formulário -->
            <form id="pixForm">
                <div class="form-group">
                    <label class="form-label" for="nome">Nome completo / Razão Social</label>
                    <input 
                        type="text" 
                        id="nome" 
                        name="nome" 
                        class="form-input" 
                        placeholder="Digite o nome do pagador"
                        required
                        autocomplete="name"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label">Tipo de Documento</label>
                    <div class="document-toggle">
                        <button type="button" class="toggle-option active" data-type="cpf">CPF</button>
                        <button type="button" class="toggle-option" data-type="cnpj">CNPJ</button>
                    </div>
                    <input 
                        type="text" 
                        id="documento" 
                        name="documento" 
                        class="form-input" 
                        placeholder="000.000.000-00"
                        required
                        maxlength="18"
                        autocomplete="off"
                    >
                    <input type="hidden" id="tipoDocumento" name="tipoDocumento" value="cpf">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="valor">Valor</label>
                    <div class="input-wrapper">
                        <span class="input-prefix">R$</span>
                        <input 
                            type="text" 
                            id="valor" 
                            name="valor" 
                            class="form-input input-with-prefix" 
                            placeholder="0,00"
                            required
                            autocomplete="off"
                        >
                    </div>
                </div>
                
                <button type="submit" class="btn-primary" id="btnSubmit">
                    Gerar PIX
                </button>
            </form>
            
            <!-- Loading -->
            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p class="loading-text">Gerando código PIX...</p>
            </div>
            
            <!-- Erro -->
            <div class="error" id="error"></div>
            
            <!-- Resultado -->
            <div class="result" id="result">
                <div class="result-header">
                    <div class="result-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        PIX gerado com sucesso
                    </div>
                    <p class="result-value" id="resultValue">R$ 0,00</p>
                </div>
                
                <!-- QR Code -->
                <div class="qrcode-container">
                    <img id="qrcode" src="" alt="QR Code PIX">
                </div>
                
                <!-- Código Copia e Cola -->
                <div class="pix-code-container">
                    <p class="pix-code-label">Código PIX Copia e Cola</p>
                    <div class="pix-code" id="pixCode"></div>
                    <button type="button" class="btn-secondary" id="btnCopy">
                        Copiar código
                    </button>
                </div>
                
                <!-- Info da Transação -->
                <div class="transaction-info" id="transactionInfo">
                    <p>ID da transação <span id="infoId">-</span></p>
                    <p>Status <span id="infoStatus">-</span></p>
                    <p>Expira em <span id="infoExpiration">-</span></p>
                </div>
                
                <!-- Botão Novo PIX -->
                <button type="button" class="btn-outline" id="btnNew">
                    Gerar novo PIX
                </button>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="footer">
            <p>SaaS de Gerar PIX &copy; <?php echo date('Y'); ?></p>
            <p>Integração <a href="https://dhrtecnologialtda.com" target="_blank">DHR Tecnologia</a></p>
        </footer>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('pixForm');
            const loading = document.getElementById('loading');
            const error = document.getElementById('error');
            const result = document.getElementById('result');
            const btnSubmit = document.getElementById('btnSubmit');
            const btnCopy = document.getElementById('btnCopy');
            const btnNew = document.getElementById('btnNew');
            
            // Elementos do toggle de documento
            const toggleOptions = document.querySelectorAll('.toggle-option');
            const documentoInput = document.getElementById('documento');
            const tipoDocumentoInput = document.getElementById('tipoDocumento');
            
            // Função para aplicar máscara de CPF
            function mascaraCPF(value) {
                value = value.replace(/\D/g, '');
                if (value.length > 11) value = value.slice(0, 11);
                
                if (value.length > 9) {
                    value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
                } else if (value.length > 6) {
                    value = value.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
                } else if (value.length > 3) {
                    value = value.replace(/(\d{3})(\d{1,3})/, '$1.$2');
                }
                
                return value;
            }
            
            // Função para aplicar máscara de CNPJ
            function mascaraCNPJ(value) {
                value = value.replace(/\D/g, '');
                if (value.length > 14) value = value.slice(0, 14);
                
                if (value.length > 12) {
                    value = value.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, '$1.$2.$3/$4-$5');
                } else if (value.length > 8) {
                    value = value.replace(/(\d{2})(\d{3})(\d{3})(\d{1,4})/, '$1.$2.$3/$4');
                } else if (value.length > 5) {
                    value = value.replace(/(\d{2})(\d{3})(\d{1,3})/, '$1.$2.$3');
                } else if (value.length > 2) {
                    value = value.replace(/(\d{2})(\d{1,3})/, '$1.$2');
                }
                
                return value;
            }
            
            // Toggle entre CPF e CNPJ
            toggleOptions.forEach(function(option) {
                option.addEventListener('click', function() {
                    // Remove active de todos
                    toggleOptions.forEach(function(opt) {
                        opt.classList.remove('active');
                    });
                    
                    // Adiciona active no clicado
                    this.classList.add('active');
                    
                    // Atualiza o tipo de documento
                    const tipo = this.getAttribute('data-type');
                    tipoDocumentoInput.value = tipo;
                    
                    // Atualiza placeholder e maxlength
                    if (tipo === 'cpf') {
                        documentoInput.placeholder = '000.000.000-00';
                        documentoInput.maxLength = 14;
                    } else {
                        documentoInput.placeholder = '00.000.000/0000-00';
                        documentoInput.maxLength = 18;
                    }
                    
                    // Limpa o campo e reaplica máscara
                    const valorAtual = documentoInput.value.replace(/\D/g, '');
                    if (tipo === 'cpf') {
                        documentoInput.value = mascaraCPF(valorAtual);
                    } else {
                        documentoInput.value = mascaraCNPJ(valorAtual);
                    }
                });
            });
            
            // Máscara de Documento (CPF ou CNPJ)
            documentoInput.addEventListener('input', function(e) {
                const tipo = tipoDocumentoInput.value;
                
                if (tipo === 'cpf') {
                    e.target.value = mascaraCPF(e.target.value);
                } else {
                    e.target.value = mascaraCNPJ(e.target.value);
                }
            });
            
            // Máscara de Valor
            const valorInput = document.getElementById('valor');
            valorInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length === 0) {
                    e.target.value = '';
                    return;
                }
                
                value = (parseInt(value) / 100).toFixed(2);
                value = value.replace('.', ',');
                value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                
                e.target.value = value;
            });
            
            // Submit do formulário
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                result.classList.remove('active');
                error.classList.remove('active');
                loading.classList.add('active');
                btnSubmit.disabled = true;
                
                const nome = document.getElementById('nome').value.trim();
                const documento = document.getElementById('documento').value.replace(/\D/g, '');
                const tipoDocumento = document.getElementById('tipoDocumento').value;
                const valor = document.getElementById('valor').value.replace(/\./g, '').replace(',', '.');
                
                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            nome: nome,
                            documento: documento,
                            tipo_documento: tipoDocumento,
                            valor: valor
                        })
                    });
                    
                    const data = await response.json();
                    
                    loading.classList.remove('active');
                    btnSubmit.disabled = false;
                    
                    if (data.sucesso) {
                        document.getElementById('resultValue').textContent = data.valor_formatado;
                        document.getElementById('qrcode').src = data.pix.qrcode_base64 || data.pix.qrcode_url;
                        document.getElementById('pixCode').textContent = data.pix.codigo_copia_cola;
                        
                        document.getElementById('infoId').textContent = data.transacao_id || '-';
                        document.getElementById('infoStatus').textContent = data.status || '-';
                        document.getElementById('infoExpiration').textContent = data.pix.data_expiracao ? 
                            new Date(data.pix.data_expiracao).toLocaleString('pt-BR') : '-';
                        
                        result.classList.add('active');
                        result.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } else {
                        error.textContent = data.erro || 'Erro desconhecido';
                        error.classList.add('active');
                    }
                    
                } catch (err) {
                    loading.classList.remove('active');
                    btnSubmit.disabled = false;
                    error.textContent = 'Erro de conexão. Tente novamente.';
                    error.classList.add('active');
                    console.error('Erro:', err);
                }
            });
            
            // Botão Copiar
            btnCopy.addEventListener('click', function() {
                const pixCode = document.getElementById('pixCode').textContent;
                
                navigator.clipboard.writeText(pixCode).then(function() {
                    btnCopy.textContent = '✓ Código copiado!';
                    btnCopy.classList.add('copied');
                    
                    setTimeout(function() {
                        btnCopy.textContent = 'Copiar código';
                        btnCopy.classList.remove('copied');
                    }, 3000);
                }).catch(function() {
                    const textarea = document.createElement('textarea');
                    textarea.value = pixCode;
                    document.body.appendChild(textarea);
                    textarea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textarea);
                    
                    btnCopy.textContent = '✓ Código copiado!';
                    btnCopy.classList.add('copied');
                    
                    setTimeout(function() {
                        btnCopy.textContent = 'Copiar código';
                        btnCopy.classList.remove('copied');
                    }, 3000);
                });
            });
            
            // Botão Novo PIX
            btnNew.addEventListener('click', function() {
                result.classList.remove('active');
                form.reset();
                
                // Reset do toggle para CPF
                toggleOptions.forEach(function(opt) {
                    opt.classList.remove('active');
                });
                document.querySelector('[data-type="cpf"]').classList.add('active');
                tipoDocumentoInput.value = 'cpf';
                documentoInput.placeholder = '000.000.000-00';
                documentoInput.maxLength = 14;
                
                document.getElementById('nome').focus();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    </script>
</body>
</html>
