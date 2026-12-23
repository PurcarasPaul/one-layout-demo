# One layout demo

A small WordPress theme for a trade business: one header, one footer and one quote form on every page. Phone numbers, address and menu are written once, in `theme/site.php`, so the number people read and the number they dial are always the same.

[Open the live demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/PurcarasPaul/one-layout-demo/main/blueprint.json) (runs in your browser, no account, first start takes a few seconds)

Things to try:

1. Open Gates from the Services menu: the form already has Gates chosen.
2. Send the form with a wrong email address: it says what is wrong and keeps your text.
3. Send a correct one: the demo shows the email the owner would get.

What is real: layout, menu, form checks, spam trap, the message when mail fails. What is not: the company, numbers and texts are invented, the look is a placeholder, and no email leaves your browser.

`demo-content/` only builds the demo. Don't install it on a real site.

Built with Claude Code and tested in a real browser on phone and desktop sizes. Licence: GPL-2.0-or-later.
