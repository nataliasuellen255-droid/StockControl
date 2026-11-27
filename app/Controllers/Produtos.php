<?php

namespace App\Controllers;

use App\Models\ProdutoModel;

class Produtos extends BaseController
{
    protected $produtoModel;

    public function __construct()
    {
        $this->produtoModel = new ProdutoModel();
    }

    // Lista, pesquisa, filtros e paginação
    public function index()
    {
        // Recebe os filtros da tela
        $busca = trim((string) $this->request->getGet('busca'));
        $categoria = trim((string) $this->request->getGet('categoria'));
        $situacao = trim((string) $this->request->getGet('situacao'));

        // Busca todos os produtos para calcular o dashboard
        $todosProdutos = $this->produtoModel->findAll();

        // Busca as categorias cadastradas
        $categorias = array_unique(
            array_column($todosProdutos, 'categoria')
        );

        // Monta a consulta dos produtos
        $this->produtoModel->resetQuery();

        if ($busca !== '') {
            $this->produtoModel->like('nome', $busca);
        }

        if ($categoria !== '') {
            $this->produtoModel->where('categoria', $categoria);
        }

        // Filtra pela situação do estoque
        if ($situacao === 'sem_estoque') {
            $this->produtoModel->where('quantidade', 0);
        } elseif ($situacao === 'estoque_baixo') {
            $this->produtoModel->where('quantidade >', 0);
            $this->produtoModel->where('quantidade <=', 5);
        } elseif ($situacao === 'disponivel') {
            $this->produtoModel->where('quantidade >', 5);
        }

        // Paginação: 5 produtos por página
        $produtos = $this->produtoModel->paginate(5);

        $dados['produtos'] = $produtos;
        $dados['pager'] = $this->produtoModel->pager;

        $dados['busca'] = $busca;
        $dados['categoriaSelecionada'] = $categoria;
        $dados['categorias'] = $categorias;
        $dados['situacaoSelecionada'] = $situacao;

        // Total de produtos cadastrados
        $dados['totalProdutos'] = count($todosProdutos);

        // Quantidade total de itens em estoque
        $dados['totalEstoque'] = array_sum(
            array_column($todosProdutos, 'quantidade')
        );

        // Produtos com estoque baixo
        $dados['estoqueBaixo'] = count(
            array_filter($todosProdutos, function ($produto) {
                return $produto['quantidade'] <= 5;
            })
        );

        // Produtos por categoria
$produtosPorCategoria = [];

foreach ($todosProdutos as $produto) {
    $categoriaAtual = $produto['categoria'];

    if (!isset($produtosPorCategoria[$categoriaAtual])) {
        $produtosPorCategoria[$categoriaAtual] = 0;
    }

    $produtosPorCategoria[$categoriaAtual]++;
}

$dados['categoriasGrafico'] = array_keys($produtosPorCategoria);
$dados['quantidadesGrafico'] = array_values($produtosPorCategoria);

// Situação do estoque
$dados['situacoesGrafico'] = [
    'Disponíveis' => count(array_filter($todosProdutos, function ($produto) {
        return $produto['quantidade'] > 5;
    })),
    'Estoque baixo' => count(array_filter($todosProdutos, function ($produto) {
        return $produto['quantidade'] > 0 && $produto['quantidade'] <= 5;
    })),
    'Sem estoque' => count(array_filter($todosProdutos, function ($produto) {
        return $produto['quantidade'] == 0;
    }))
];

        return view('produtos/index', $dados);
    }

    // Abre o formulário de cadastro
    public function criar()
    {
        return view('produtos/criar');
    }

    // Salva um novo produto
    public function salvar()
    {
        $regras = [
            'nome' => [
    'rules' => 'required|min_length[2]|is_unique[produtos.nome]',
    'errors' => [
        'is_unique' => 'Este produto já está cadastrado. Escolha outro nome.'
    ]
],
            'descricao' => 'required',
            'preco' => 'required|decimal|greater_than[0]',
            'quantidade' => 'required|integer|greater_than_equal_to[0]',
            'categoria' => 'required'
        ];

        if (!$this->validate($regras)) {
            return redirect()->back()
                ->withInput()
                ->with('erros', $this->validator->getErrors());
        }

        $this->produtoModel->insert([
            'nome' => $this->request->getPost('nome'),
            'descricao' => $this->request->getPost('descricao'),
            'preco' => $this->request->getPost('preco'),
            'quantidade' => $this->request->getPost('quantidade'),
            'categoria' => $this->request->getPost('categoria')
        ]);

        return redirect()->to('/produtos')
            ->with('sucesso', 'Produto cadastrado com sucesso!');
    }

    // Abre o formulário de edição
    public function editar($id)
    {
        $dados['produto'] = $this->produtoModel->find($id);

        if (!$dados['produto']) {
            return redirect()->to('/produtos');
        }

        return view('produtos/editar', $dados);
    }

    // Atualiza um produto
    public function atualizar($id)
    {
        $regras = [
           'nome' => [
    'rules' => 'required|min_length[2]|is_unique[produtos.nome,id,' . $id . ']',
    'errors' => [
        'is_unique' => 'Este produto já está cadastrado. Escolha outro nome.'
    ]
],
            'descricao' => 'required',
            'preco' => 'required|decimal|greater_than[0]',
            'quantidade' => 'required|integer|greater_than_equal_to[0]',
            'categoria' => 'required'
        ];

        if (!$this->validate($regras)) {
            return redirect()->back()
                ->withInput()
                ->with('erros', $this->validator->getErrors());
        }

        $this->produtoModel->update($id, [
            'nome' => $this->request->getPost('nome'),
            'descricao' => $this->request->getPost('descricao'),
            'preco' => $this->request->getPost('preco'),
            'quantidade' => $this->request->getPost('quantidade'),
            'categoria' => $this->request->getPost('categoria')
        ]);

        return redirect()->to('/produtos')
            ->with('sucesso', 'Produto atualizado com sucesso!');
    }

    // Exclui um produto
    public function excluir($id)
    {
        $this->produtoModel->delete($id);

        return redirect()->to('/produtos');
    }
}