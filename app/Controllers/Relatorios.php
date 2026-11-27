<?php

namespace App\Controllers;

use App\Models\ProdutoModel;

class Relatorios extends BaseController
{
    public function index()
    {
        $produtoModel = new ProdutoModel();

        $dados['produtos'] = $produtoModel->orderBy('nome', 'ASC')->findAll();

        $dados['totalProdutos'] = count($dados['produtos']);

        $dados['totalEstoque'] = array_sum(
            array_column($dados['produtos'], 'quantidade')
        );

        $dados['valorTotal'] = 0;

        foreach ($dados['produtos'] as $produto) {
            $dados['valorTotal'] += $produto['preco'] * $produto['quantidade'];
        }

        return view('relatorios/index', $dados);
    }
}