# Exemplo de Teste com Mocks em PHP

Este projeto demonstra como usar o paradigma de **mocks** em testes PHP com PHPUnit.

## Estrutura do Projeto

```
├── src/
│   ├── EmailServiceInterface.php  # Interface para serviço de email
│   └── UserService.php           # Classe principal a ser testada
├── tests/
│   └── UserServiceTest.php       # Testes usando mocks
├── composer.json                 # Configuração do Composer
├── phpunit.xml                   # Configuração do PHPUnit
└── README.md                     # Este arquivo
```

## O que são Mocks?

**Mocks** são objetos simulados que imitam o comportamento de objetos reais de forma controlada. Eles são usados para:

- Isolar a unidade de código sendo testada
- Simular dependências externas (APIs, banco de dados, etc.)
- Verificar se métodos foram chamados com os parâmetros corretos
- Controlar o retorno de métodos para testar diferentes cenários

## Exemplo Prático

O projeto contém:

### `UserService` 
Classe que registra usuários e envia email de boas-vindas. Depende de um `EmailServiceInterface`.

### `UserServiceTest`
Testes que usam mocks para simular o serviço de email, permitindo testar:
- ✅ Registro bem-sucedido com envio de email
- ✅ Validação de dados de entrada
- ✅ Comportamento quando o envio de email falha
- ✅ Verificação de parâmetros passados para o mock

## Instalação e Execução

1. **Instalar dependências:**
   ```bash
   composer install
   ```

2. **Executar os testes:**
   ```bash
   composer test
   ```
   
   Ou diretamente:
   ```bash
   ./vendor/bin/phpunit
   ```

## Conceitos de Mock Demonstrados

### 1. Criação de Mock
```php
$this->emailServiceMock = $this->createMock(EmailServiceInterface::class);
```

### 2. Expectativas de Chamada
```php
$this->emailServiceMock
    ->expects($this->once())  // Espera ser chamado exatamente uma vez
    ->method('send')          // No método 'send'
```

### 3. Verificação de Parâmetros
```php
->with(
    $this->equalTo($email),           // Parâmetro exato
    $this->stringContains($name),     // String que contém o nome
    $this->isType('string')           // Tipo de dado
)
```

### 4. Simulação de Retorno
```php
->willReturn(true);  // Simula retorno verdadeiro
```

### 5. Verificação de Não-Chamada
```php
$this->emailServiceMock
    ->expects($this->never())  // Nunca deve ser chamado
    ->method('send');
```

## Vantagens dos Mocks

- **Isolamento**: Testa apenas a lógica da classe, não suas dependências
- **Velocidade**: Não faz chamadas reais para APIs ou banco de dados
- **Controle**: Simula diferentes cenários (sucesso, falha, etc.)
- **Verificação**: Confirma se as interações aconteceram como esperado
