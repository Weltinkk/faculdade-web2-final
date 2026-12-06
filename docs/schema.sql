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

-- Sessões de login. Na Vercel cada requisição pode rodar em uma máquina diferente,
-- então a sessão não pode ficar salva em arquivo.
CREATE TABLE IF NOT EXISTS sessoes (
    id             VARCHAR(128) PRIMARY KEY,
    dados          TEXT NOT NULL,
    atualizado_em  TIMESTAMP NOT NULL DEFAULT NOW()
);
