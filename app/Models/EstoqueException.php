<?php

namespace App\Models;

use Exception;

// Lançada quando uma movimentação não pode ser feita por regra de negócio
// (ex.: saída maior que o saldo). O controller captura e mostra a mensagem na tela.
class EstoqueException extends Exception
{
}
