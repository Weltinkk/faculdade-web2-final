-- Script de criação do banco (PostgreSQL)
CREATE TABLE IF NOT EXISTS usuarios (
    id          SERIAL PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    senha_hash  VARCHAR(255) NOT NULL,
    criado_em   TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS categorias (
    id          SERIAL PRIMARY KEY,
    nome        VARCHAR(80) NOT NULL,
    descricao   VARCHAR(255),
    usuario_id  INTEGER NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    criado_em   TIMESTAMP NOT NULL DEFAULT NOW(),
    CONSTRAINT uq_categorias_usuario_nome UNIQUE (usuario_id, nome)
);

CREATE TABLE IF NOT EXISTS produtos (
    id                SERIAL PRIMARY KEY,
    sku               VARCHAR(40)  NOT NULL,
    nome              VARCHAR(120) NOT NULL,
    quantidade_atual  INTEGER NOT NULL DEFAULT 0 CHECK (quantidade_atual >= 0),
    estoque_minimo    INTEGER NOT NULL DEFAULT 0 CHECK (estoque_minimo >= 0),
    categoria_id      INTEGER NOT NULL REFERENCES categorias(id) ON DELETE RESTRICT,
    usuario_id        INTEGER NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    criado_em         TIMESTAMP NOT NULL DEFAULT NOW(),
    CONSTRAINT uq_produtos_usuario_sku UNIQUE (usuario_id, sku)
);

CREATE INDEX IF NOT EXISTS idx_produtos_categoria_id ON produtos(categoria_id);

-- Histórico de entradas e saídas. A quantidade do produto só muda por aqui.
-- Não tem UPDATE nem DELETE: alterar uma movimentação antiga quebraria o saldo_apos das seguintes.
CREATE TABLE IF NOT EXISTS movimentacoes (
    id          SERIAL PRIMARY KEY,
    produto_id  INTEGER NOT NULL REFERENCES produtos(id),
    usuario_id  INTEGER NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    tipo        VARCHAR(10) NOT NULL CHECK (tipo IN ('ENTRADA', 'SAIDA')),
    quantidade  INTEGER NOT NULL CHECK (quantidade > 0),
    saldo_apos  INTEGER NOT NULL CHECK (saldo_apos >= 0),
    observacao  VARCHAR(255),
    data_hora   TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_movimentacoes_produto_id ON movimentacoes(produto_id);

-- Sessões de login. Na Vercel cada requisição pode rodar em uma máquina diferente,
-- então a sessão não pode ficar salva em arquivo.
CREATE TABLE IF NOT EXISTS sessoes (
    id             VARCHAR(128) PRIMARY KEY,
    dados          TEXT NOT NULL,
    atualizado_em  TIMESTAMP NOT NULL DEFAULT NOW()
);
