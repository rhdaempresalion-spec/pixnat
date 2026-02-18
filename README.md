# SaaS de Gerar PIX

Sistema de geração de PIX dinâmico integrado com a API DHR Tecnologia.

## Funcionalidades

- Geração de PIX Copia e Cola
- QR Code dinâmico
- Interface clean e responsiva
- **Suporte a CPF e CNPJ**
- Validação completa de CPF e CNPJ
- Máscara automática de documentos
- Máscara de valores monetários
- Toggle intuitivo para seleção de tipo de documento

## Deploy no Railway

### 1. Faça fork ou clone este repositório

### 2. Crie um novo projeto no Railway
- Acesse [railway.app](https://railway.app)
- Clique em "New Project"
- Selecione "Deploy from GitHub repo"
- Escolha este repositório

### 3. Configure as variáveis de ambiente

No Railway, vá em **Variables** e adicione:

| Variável | Descrição | Obrigatória |
|----------|-----------|-------------|
| `DHR_PUBLIC_KEY` | Sua chave pública da DHR | ✅ Sim |
| `DHR_SECRET_KEY` | Sua chave secreta da DHR | ✅ Sim |
| `PIX_EXPIRATION_DAYS` | Dias para expirar o PIX (padrão: 1) | ❌ Não |
| `SYSTEM_NAME` | Nome do sistema (padrão: SaaS de Gerar PIX) | ❌ Não |
| `DEBUG_MODE` | Modo debug - true/false (padrão: false) | ❌ Não |

### 4. Deploy automático
O Railway fará o deploy automaticamente após configurar as variáveis.

## Variáveis de Ambiente

```env
# OBRIGATÓRIAS
DHR_PUBLIC_KEY=pk_sua_chave_publica
DHR_SECRET_KEY=sk_sua_chave_secreta

# OPCIONAIS
PIX_EXPIRATION_DAYS=1
SYSTEM_NAME=SaaS de Gerar PIX
DEBUG_MODE=false
```

## API - Uso Programático

### Endpoint

```
POST /api.php
Content-Type: application/json
```

### Payload para CPF

```json
{
    "nome": "João da Silva",
    "documento": "12345678901",
    "tipo_documento": "cpf",
    "valor": "150.00"
}
```

### Payload para CNPJ

```json
{
    "nome": "Empresa LTDA",
    "documento": "12345678000199",
    "tipo_documento": "cnpj",
    "valor": "1500.00"
}
```

### Resposta de Sucesso

```json
{
    "sucesso": true,
    "transacao_id": "abc123",
    "status": "pending",
    "valor": 150.00,
    "valor_formatado": "R$ 150,00",
    "pix": {
        "codigo_copia_cola": "00020126...",
        "qrcode_url": "https://...",
        "qrcode_base64": "data:image/png;base64,...",
        "data_expiracao": "2024-01-01T00:00:00Z"
    },
    "cliente": {
        "nome": "João da Silva",
        "documento": "12345678901",
        "tipo_documento": "cpf"
    }
}
```

## Estrutura do Projeto

```
├── index.php          # Interface do usuário (CPF/CNPJ)
├── api.php            # Endpoint da API
├── DHRApi.php         # Classe de integração DHR
├── config.php         # Configurações (variáveis de ambiente)
├── .htaccess          # Configurações Apache
├── Procfile           # Configuração Railway
├── nixpacks.toml      # Build config Railway
└── README.md          # Este arquivo
```

## Hospedagem Compartilhada

Para hospedar em servidor compartilhado tradicional:

1. Faça upload de todos os arquivos
2. Edite `config.php` diretamente com suas chaves ou configure variáveis de ambiente
3. Certifique-se que a extensão cURL do PHP está habilitada

## Tecnologias

- PHP 8.x
- HTML5 / CSS3
- JavaScript (Vanilla)
- API DHR Tecnologia

## Changelog

### v1.1.0
- Adicionado suporte a CNPJ
- Toggle para seleção entre CPF e CNPJ
- Validação completa de CNPJ (dígitos verificadores)
- Máscara automática para CNPJ (00.000.000/0000-00)
- Atualização da API para aceitar tipo de documento
- Documentação atualizada

### v1.0.0
- Versão inicial com suporte a CPF

## Licença

MIT License
