# Avante ERP: site

Página de apresentação do **Avante ERP**, da Algorithmus, para [avanteerp.com.br](https://avanteerp.com.br/).

| Pasta | O que é |
|---|---|
| `avante-site/` | Plugin do WordPress |
| `dist/avante-site.zip` | O mesmo plugin, pronto para instalar pelo painel |
| `site/` | A página em HTML, CSS e JavaScript puros. É daqui que o plugin é gerado |
| `montar-plugin.js` | Atualiza o plugin a partir de `site/` |

## Instalar

Requer WordPress 6.0 e PHP 7.4 ou mais novos.

1. Faça uma cópia completa do site atual (arquivos e banco de dados).
2. Painel › Plugins › Adicionar plugin › Enviar plugin › `dist/avante-site.zip`. Ative.
3. A ativação cria a página **Avante ERP em rascunho**, com o shortcode `[avante_site]`. O site no ar não muda. Confira a prévia.
4. Para colocar no ar: publique a página e escolha-a em **Configurações › Leitura › Página inicial**.
5. Limpe todos os caches (plugin, hospedagem e CDN).

**Para voltar atrás:** escolha de novo a página inicial anterior em Configurações › Leitura e limpe os caches. Faça isso antes de desativar o plugin, senão a página inicial fica em branco.

## Como funciona

- Páginas com `[avante_site]` são mostradas em tela cheia, sem cabeçalho, rodapé nem estilos do tema.
- `wp_head()`, `wp_body_open()` e `wp_footer()` são mantidos, então plugins de métricas continuam funcionando.
- O plugin não coleta dados e não carrega nada de outros servidores.
- Para tirar outros estilos da página, use o filtro `avs_dequeue_styles`.

## Se algo não aparecer direito

- **Estilos ou imagens com erro 404:** se houver um plugin que esconde os caminhos do WordPress, atualize as regras dele.
- **Outra página no lugar da nova:** se o plugin do site anterior ocupar a página inicial, desative-o depois de conferir a prévia.
- **Frase de entrada travada:** se houver otimização que adia ou junta JavaScript, exclua `avante-site/js/site.js` dela.

## Conferir depois de publicar

- [ ] A página abre com e sem `www`, no computador e no celular
- [ ] A frase "Tecnologia para o seu jeito de trabalhar." aparece ao entrar e sai sozinha
- [ ] O WhatsApp abre a conversa com (49) 92003-3448
- [ ] "Entrar no sistema" abre `https://app.avanteerp.com.br/log-in`
- [ ] Nenhum erro 404 no console do navegador

## Alterar a página

Edite os arquivos em `site/`, aumente a versão em `avante-site/avante-site.php` (duas linhas) e rode:

```powershell
node montar-plugin.js
tar -a -c -f dist/avante-site.zip avante-site
```

Os dados mostrados nas telas são fictícios.
