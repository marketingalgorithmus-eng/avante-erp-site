# Avante ERP: site

Site de apresentação do **Avante ERP**, da Algorithmus, para [avanteerp.com.br](https://avanteerp.com.br/).

| Pasta | O que é |
|---|---|
| `avante-site/` | Plugin do WordPress |
| `dist/avante-site.zip` | O mesmo plugin, pronto para instalar pelo painel |
| `site/` | O site em HTML, CSS e JavaScript puros. É daqui que o plugin é gerado |
| `site/fontes/` | Textos das páginas e o script que monta os arquivos HTML |
| `montar-plugin.js` | Atualiza o plugin a partir de `site/` |

## Instalar

Requer WordPress 6.0 e PHP 7.4 ou mais novos.

1. Faça uma cópia completa do site atual (arquivos e banco de dados).
2. Painel › Plugins › Adicionar plugin › Enviar plugin › `dist/avante-site.zip`. Ative.
3. A ativação cria **23 páginas em rascunho**. O site no ar não muda. Confira a prévia.
4. Em Páginas › Rascunhos, selecione as páginas do Avante e use Edição em massa › Situação › Publicado. **Deixe de fora as 5 páginas do blog** (veja abaixo).
5. Escolha **Avante ERP** em **Configurações › Leitura › Página inicial**.
6. Limpe todos os caches (plugin, hospedagem e CDN).

**Se a versão 1.0.0 já estiver instalada:** envie o ZIP novo e confirme a substituição. A página inicial é mantida como está, e as outras são criadas em rascunho. Publique as outras no mesmo momento da troca: enquanto estiverem em rascunho, os links para elas levam à página inicial.

**Blog:** os textos são de exemplo e precisam de revisão. Enquanto a página "Blog do Avante" estiver em rascunho, o link do blog não aparece para os visitantes. Depois da revisão, tire de `site/fontes/montar.js` o `rascunho: true` (bloqueia os buscadores) e a faixa de aviso, gere de novo e publique.

**Para voltar atrás:** escolha de novo a página inicial anterior em Configurações › Leitura e limpe os caches. Faça isso antes de desativar o plugin, senão a página inicial fica em branco.

## Como funciona

- Cada página usa o shortcode `[avante_site pagina="nome"]`; sem `pagina`, mostra a inicial. O nome é o do arquivo em `avante-site/templates/`.
- Os links do menu seguem o endereço de cada página no WordPress, mesmo se ele mudar.
- Se já existir uma página com o mesmo endereço, o WordPress acrescenta um número, como `/financeiro-2/`. Confira os endereços antes de publicar.
- O mapa do site é o do WordPress (`/wp-sitemap.xml`) ou o do plugin de SEO em uso. O `site/sitemap.xml` serve só para a versão sem WordPress.
- Páginas com `[avante_site]` são mostradas em tela cheia, sem cabeçalho, rodapé nem estilos do tema.
- `wp_head()`, `wp_body_open()` e `wp_footer()` são mantidos, então plugins de métricas continuam funcionando.
- O plugin não coleta dados e não carrega nada de outros servidores.
- Para tirar outros estilos da página, use o filtro `avs_dequeue_styles`.

## Se algo não aparecer direito

- **Estilos ou imagens com erro 404:** se houver um plugin que esconde os caminhos do WordPress, atualize as regras dele.
- **Outra página no lugar da nova:** se o plugin do site anterior ocupar a página inicial, desative-o depois de conferir a prévia.
- **Frase de entrada travada:** se houver otimização que adia ou junta JavaScript, exclua `avante-site/js/site.js` dela.

## Conferir depois de publicar

- [ ] Todas as páginas do menu Recursos abrem
- [ ] A página inicial abre com e sem `www`, no computador e no celular
- [ ] A frase "Tecnologia para o seu jeito de trabalhar." aparece ao entrar e sai sozinha
- [ ] O WhatsApp abre a conversa com (49) 92003-3448
- [ ] "Entrar no sistema" abre `https://app.avanteerp.com.br/log-in`
- [ ] Nenhum erro 404 no console do navegador

## Alterar o site

- Textos das páginas de função: `site/fontes/funcoes.js`
- Menu e rodapé: `site/fontes/montar.js`
- Página inicial: `site/index.html`

Aumente a versão em `avante-site/avante-site.php` (duas linhas) e rode no PowerShell. O `tar` do Git Bash não gera ZIP.

```powershell
node site/fontes/montar.js
node montar-plugin.js
tar -a -c -f dist/avante-site.zip avante-site
```

Os dados mostrados nas telas são fictícios.
