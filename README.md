# AI Assistant - HCC

Joomla-plugin voor HCC-groeperingen en openbare RSS-agenda’s bij AI Assistant.

## Installatie

Installeer de component AI Assistant en installeer daarna deze plugin via de Joomla-extensiebeheerder. Activeer de plugin onder Systeem → Plugins.

```bash
zip -r plg_aiassistant_hcc-1.0.0.zip hcc.xml services src language
```

De plugin leest de tabel `#__HCCGroeperingen` met de velden `code`, `naam` en `url`. De pluginopties regelen agenda’s, cacheduur, voorkeursgroep in de samenvatting en aanvullende instructies. De agenda blijft chronologisch.
