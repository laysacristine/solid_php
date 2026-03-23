<?php

interface RepositorioPedido {
    public function salvar(float $valor);
}

interface ServicoNotificacao {
    public function enviar(string $mensagem);
}

interface EstrategiaDesconto {
    public function calcular(float $valor): float;
}

class DescontoVip implements EstrategiaDesconto {
    public function calcular(float $valor): float {
        return $valor * 0.2;
    }
}

class DescontoRegular implements EstrategiaDesconto {
    public function calcular(float $valor): float {
        return $valor * 0.1;
    }
}

class MySQLDatabase implements RepositorioPedido {
    public function salvar(float $valor) {
        echo "Salvando no MySQL: R$ {$valor} <br>";
    }
}

class EmailService implements ServicoNotificacao {
    public function enviar(string $mensagem) {
        echo "E-mail enviado: {$mensagem} <br>";
    }
}


class Pedido
{
    private $valor;
    private $db;
    private $notificador;

    public function __construct(float $valor, RepositorioPedido $db, ServicoNotificacao $notificador)
    {
        $this->valor = $valor;
        $this->db = $db;
        $this->notificador = $notificador;
    }

    public function processar(EstrategiaDesconto $estrategia)
    {
        $desconto = $estrategia->calcular($this->valor);
        $valorFinal = $this->valor - $desconto;

        $this->db->salvar($valorFinal);
        $this->notificador->enviar("Pedido de R$ {$valorFinal} processado com sucesso.");
    }
}

$pedido = new Pedido(100.00, new MySQLDatabase(), new EmailService());

$pedido->processar(new DescontoVip());

