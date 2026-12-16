# Recomendações de Performance e Otimização

Este documento reúne boas práticas e recomendações para melhorar o desempenho, o carregamento e a experiência dos usuários no site.

O objetivo é manter o site otimizado, reduzir o tempo de carregamento e aproveitar melhor os recursos do navegador e do servidor.

## 1. Configurações do `.htaccess`

O arquivo `.htaccess` contém configurações importantes para otimização e segurança do site.

### Redirecionamento HTTPS

Todas as requisições HTTP são redirecionadas automaticamente para HTTPS.

Isso garante que o acesso ao site seja realizado por uma conexão segura, evitando que a mesma página seja acessada por protocolos diferentes.

### Remoção de barras finais nas URLs

O arquivo também remove barras (`/`) desnecessárias no final das URLs, exceto quando o endereço corresponde a um diretório existente.

Isso ajuda a manter uma estrutura de URLs padronizada e evita possíveis duplicações de páginas para mecanismos de busca.

### Compressão e cache de arquivos

Foram adicionadas configurações de cache utilizando `mod_expires`.

O objetivo é fazer com que o navegador armazene determinados arquivos localmente, evitando baixá-los novamente a cada visita.

Os períodos configurados são:

| Tipo de arquivo | Tempo de cache |
|---|---|
| Imagens (WebP, JPEG, PNG e SVG) | 1 mês |
| Vídeos MP4 | 1 mês |
| Fontes WOFF2 | 1 ano |
| CSS | 1 ano |
| JavaScript | 1 ano |

Para arquivos CSS e JavaScript com nomes versionados ou hash gerados pelo Vite, o cache de longa duração é especialmente interessante, pois alterações no conteúdo geram novos nomes de arquivos.

**Atenção:** o cache de um ano deve ser utilizado somente quando os arquivos possuem versionamento adequado. Também é importante garantir que o módulo `mod_expires` esteja habilitado no servidor.

### Cache-Control e arquivos imutáveis

Foi adicionada uma configuração específica para arquivos JavaScript com prefixo `app-`.

A diretiva `Cache-Control` utiliza:

- `public`: permite o armazenamento em cache.
- `max-age=31536000`: define a validade do cache em um ano.
- `immutable`: informa ao navegador que o arquivo não será alterado durante esse período.

Isso evita requisições desnecessárias para arquivos que já estão armazenados no navegador.

---

## 2. Otimização de imagens

As imagens podem representar uma parte significativa do tamanho total de uma página. Por isso, é importante otimizá-las antes de adicioná-las ao projeto.

### Formatos recomendados

Sempre que possível, utilizar **WebP** para imagens fotográficas e imagens que não precisam de transparência vetorial.

O WebP oferece boa qualidade visual com tamanhos de arquivo menores em comparação com formatos tradicionais, como JPEG e PNG.

Outras recomendações:

- Utilizar SVG para logos, ícones e elementos vetoriais.
- Evitar imagens PNG quando não houver necessidade de transparência ou de suas características específicas.
- Redimensionar imagens de acordo com suas dimensões reais de exibição.
- Evitar enviar imagens muito grandes para serem exibidas em espaços pequenos.
- Comprimir as imagens antes de adicioná-las ao projeto.

### Carregamento das imagens

Utilizar os atributos de carregamento conforme a importância da imagem:

- `loading="eager"`: carrega a imagem imediatamente, sem aguardar o carregamento sob demanda.
- `fetchpriority="high"`: informa ao navegador que o recurso possui alta prioridade de carregamento.
- `loading="lazy"`: adia o carregamento de imagens que ainda não estão próximas da área visível.

Imagens importantes para a renderização inicial, especialmente a imagem principal (LCP), podem receber prioridade alta.

Imagens localizadas em seções mais abaixo da página devem utilizar carregamento sob demanda.

Evite aplicar `fetchpriority="high"` indiscriminadamente em várias imagens, pois isso pode prejudicar a priorização dos recursos realmente importantes.

---

## 3. Otimização de fontes

Sempre que o projeto utilizar fontes externas, recomenda-se baixá-las e armazená-las localmente.

Isso evita depender de servidores externos para carregar as fontes e reduz a quantidade de conexões necessárias durante a abertura do site.

### Onde armazenar as fontes?

Em projetos que utilizam Vite, recomenda-se armazenar os arquivos dentro de `resources`, por exemplo:

```text
resources/
└── fonts/
    ├── inter-regular.woff2
    ├── inter-medium.woff2
    └── inter-bold.woff2
```

O Vite processa os arquivos importados a partir de `resources`, gerenciando seus caminhos e incluindo-os no processo de build.

Arquivos colocados diretamente em `public` são tratados de maneira diferente: são copiados sem processamento pelo Vite.

Por isso, para fontes que fazem parte dos estilos da aplicação, prefira `resources/fonts`.

### Formato recomendado

Priorize o formato **WOFF2**.

Ele possui boa compressão e é amplamente suportado pelos navegadores modernos, sendo uma ótima opção para fontes utilizadas em sites.

### Configuração com @font-face

As fontes devem ser declaradas no CSS utilizando `@font-face`.

Exemplo:

```css
@font-face {
    font-family: 'Inter';
    src: url('../fonts/inter-regular.woff2') format('woff2');
    font-weight: 400;
    font-style: normal;
    font-display: swap;
}
```

O `font-display: swap` permite que o navegador exiba uma fonte alternativa enquanto a fonte personalizada é carregada, evitando que o texto fique invisível durante o carregamento.

Sempre que possível, utilizar apenas os pesos e estilos realmente necessários no projeto.

---

## 4. Boas práticas gerais

Além das otimizações anteriores, algumas práticas devem ser consideradas durante o desenvolvimento:

- Evitar carregar bibliotecas JavaScript que não são utilizadas.
- Remover CSS não utilizado.
- Evitar importar bibliotecas completas quando apenas alguns recursos são necessários.
- Utilizar o carregamento sob demanda para imagens e conteúdos fora da primeira visualização.
- Evitar scripts desnecessários no carregamento inicial.
- Manter dependências atualizadas.
- Utilizar o build de produção do Vite para disponibilizar os arquivos otimizados.
- Avaliar o desempenho utilizando ferramentas como Google Lighthouse e PageSpeed Insights.

---

## 5. Ferramentas recomendadas

| Ferramenta | Finalidade |
|---|---|
| Google PageSpeed Insights | Avaliar desempenho e Core Web Vitals |
| Lighthouse | Identificar problemas de performance e acessibilidade |
| Squoosh | Comprimir e converter imagens |
| Google Fonts | Consultar e baixar fontes para utilização local |

**Referências:**

- https://pagespeed.web.dev/
- https://developer.chrome.com/docs/lighthouse/
- https://squoosh.app/
- https://web.dev/articles/optimize-webfont-loading

---

**Observação:** as recomendações deste documento devem ser consideradas durante novas implementações e manutenções, mantendo a preocupação com desempenho desde o desenvolvimento até a publicação em produção.