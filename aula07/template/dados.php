<?php
// Dados mockados para o sistema de cafeteria

// Array de cafés
$cafes = [
    [
        'id' => 1,
        'nome' => 'Expresso',
        'descricao' => 'Café puro e forte, extraído sob alta pressão.',
        'preco' => 5.50,
        'imagem' => 'https://media.gettyimages.com/id/1358132613/pt/foto/refreshing-hot-cup-of-coffee-at-a-cafe.jpg?s=2048x2048&w=gi&k=20&c=JgNASVTtw9dEUr4wwB8IfbKVM-mUp4M3P6qbXLuo3_c=',
        'categoria' => 'cafe',
        'ingredientes' => 'Grãos de café 100% arábica, moagem fina.',
        'detalhes' => 'Nosso café expresso é preparado com grãos selecionados e torrados artesanalmente. Apresenta sabor intenso com notas de chocolate amargo e caramelo.'
    ],
    [
        'id' => 2,
        'nome' => 'Cappuccino',
        'descricao' => 'Café expresso com leite vaporizado e espuma cremosa.',
        'preco' => 7.90,
        'imagem' => 'https://media.gettyimages.com/id/1484464555/pt/foto/sip-savor-and-enjoy-a-perfectly-crafted-cappuccino-with-a-beautiful-twist.jpg?s=2048x2048&w=gi&k=20&c=nRQnNNRYcNpmlbLxuKri-HI0O6UF-CMjcsezfpB2CSA=',
        'categoria' => 'cafe',
        'ingredientes' => 'Café expresso, leite vaporizado, espuma de leite, canela em pó.',
        'detalhes' => 'Tradicional bebida italiana com proporções perfeitas de café expresso, leite vaporizado e espuma de leite. Finalizado com uma pitada de canela em pó.'
    ],
    [
        'id' => 3,
        'nome' => 'Latte',
        'descricao' => 'Café expresso com leite vaporizado e fina camada de espuma.',
        'preco' => 8.50,
        'imagem' => 'https://media.gettyimages.com/id/1206279545/pt/foto/close-up-view-of-young-woman-preparing-a-coffee-by-drawing-a-flower-with-milk.jpg?s=2048x2048&w=gi&k=20&c=8SozjPbUgoaeVZX_TTJ-TzbmdVndSXgqVImZjKNNAng=',
        'categoria' => 'cafe',
        'ingredientes' => 'Café expresso, leite vaporizado, espuma de leite.',
        'detalhes' => 'Suave e cremoso, nosso latte combina o sabor marcante do café expresso com a textura aveludada do leite perfeitamente vaporizado.'
    ],
    [
        'id' => 4,
        'nome' => 'Mocha',
        'descricao' => 'Café expresso com chocolate, leite vaporizado e chantilly.',
        'preco' => 9.90,
        'imagem' => 'https://media.gettyimages.com/id/157675911/pt/foto/cappuccino-aos-com-roda-de-molho-de-chocolate.jpg?s=1024x1024&w=gi&k=20&c=xEyFRvE1-Cb4LHxDeN6_OCAR01-ppbvEdAwkbt99HOY=',
        'categoria' => 'cafe',
        'ingredientes' => 'Café expresso, calda de chocolate, leite vaporizado, chantilly.',
        'detalhes' => 'Uma deliciosa combinação de café expresso com chocolate derretido e leite vaporizado, finalizado com chantilly e raspas de chocolate.'
    ]
];

// Array de doces
$doces = [
    [
        'id' => 5,
        'nome' => 'Brownie',
        'descricao' => 'Brownie de chocolate com nozes.',
        'preco' => 8.00,
        'imagem' => 'https://media.gettyimages.com/id/1266242555/pt/foto/homemade-chocolate-brownie-on-a-rustic-wooden-table.jpg?s=612x612&w=gi&k=20&c=hY1-iG1-22ABizUUu3lOLSLDEPRVpf1bAtWDsN8od0A=',
        'categoria' => 'doce',
        'ingredientes' => 'Chocolate meio amargo, manteiga, açúcar, ovos, farinha de trigo, nozes.',
        'detalhes' => 'Nosso brownie é denso e úmido, com textura levemente crocante por fora e macio por dentro. Feito com chocolate belga e nozes selecionadas.'
    ],
    [
        'id' => 6,
        'nome' => 'Cheesecake',
        'descricao' => 'Cheesecake de frutas vermelhas.',
        'preco' => 10.50,
        'imagem' => 'https://media.gettyimages.com/id/1045197702/pt/foto/slice-of-dessert.jpg?s=2048x2048&w=gi&k=20&c=usMGLqt-ImA8ZW9iHB-LtU3MyIjYosLaDc7l0RaiPXo=',
        'categoria' => 'doce',
        'ingredientes' => 'Cream cheese, açúcar, ovos, base de biscoito, geleia de frutas vermelhas.',
        'detalhes' => 'Cremoso cheesecake com base crocante de biscoito e cobertura de frutas vermelhas. Equilibra perfeitamente a acidez das frutas com a doçura do cream cheese.'
    ],
    [
        'id' => 7,
        'nome' => 'Croissant',
        'descricao' => 'Croissant folhado tradicional.',
        'preco' => 6.50,
        'imagem' => 'https://media.gettyimages.com/id/489647961/pt/foto/croissants.jpg?s=1024x1024&w=gi&k=20&c=_6xdP_HDpOxEipJ-_MpBXm4f0_QvsDr0Mw-bME2e8ms=',
        'categoria' => 'doce',
        'ingredientes' => 'Farinha de trigo, manteiga, açúcar, fermento, sal.',
        'detalhes' => 'Croissant artesanal feito com manteiga francesa e fermentação natural, resultando em massa leve e crocante com delicadas camadas.'
    ]
];

// Array de salgados
$salgados = [
    [
        'id' => 8,
        'nome' => 'Quiche Lorraine',
        'descricao' => 'Quiche de bacon e queijo.',
        'preco' => 12.90,
        'imagem' => 'https://media.gettyimages.com/id/155095151/pt/foto/quiche-de-presunto-e-queijo-com-sumo-de-laranja.jpg?s=612x612&w=gi&k=20&c=LGbvEHKvdrEHC5p2kMAvfnQkkt8zu2twLzjmG2yRMGU=',
        'categoria' => 'salgado',
        'ingredientes' => 'Massa podre, bacon, queijo gruyère, creme de leite fresco, ovos, noz-moscada.',
        'detalhes' => 'Tradicional quiche francesa com recheio cremoso de bacon crocante e queijo gruyère. Servida quente, possui massa amanteigada e crocante.'
    ],
    [
        'id' => 9,
        'nome' => 'Pão de Queijo',
        'descricao' => 'Pão de queijo mineiro tradicional.',
        'preco' => 4.50,
        'imagem' => 'https://media.gettyimages.com/id/1367852883/pt/foto/breakfast-with-traditional-brazilian-cheese-bread.jpg?s=612x612&w=gi&k=20&c=WA9SJ_mm5TMotKV_FJcPcf6iRK-jd7mnULH8AFehJaA=',
        'categoria' => 'salgado',
        'ingredientes' => 'Polvilho, queijo minas, óleo, leite, ovos, sal.',
        'detalhes' => 'Pão de queijo mineiro autêntico, com casquinha crocante e interior macio e elástico. Feito com queijo minas curado de fazendas selecionadas.'
    ],
    [
        'id' => 10,
        'nome' => 'Sanduíche Natural',
        'descricao' => 'Sanduíche de frango com alface e tomate.',
        'preco' => 11.90,
        'imagem' => 'https://media.gettyimages.com/id/1279347426/pt/foto/sourdough-sandwiches-with-arugula-and-truffled-antipasti-eggplants.jpg?s=612x612&w=gi&k=20&c=rl3WeVHX9Uk2n3QM-m0nJq8MXcD9sYFefpWzCbGo1mI=',
        'categoria' => 'salgado',
        'ingredientes' => 'Pão integral, peito de frango desfiado, maionese caseira, alface, tomate, cenoura ralada.',
        'detalhes' => 'Sanduíche leve e saboroso feito com pão integral artesanal, peito de frango temperado e legumes frescos. Acompanha maionese caseira de ervas.'
    ]
];


?>