# Lopescte NFS-e Nacional PHP

Base independente de Adianti para integração com a NFS-e Nacional, com alvo
PHP 8.2–8.5.

O pacote está em fase inicial. Ele ainda **não está homologado** e não transmite
documentos. Endpoints, schemas e domínios devem ser carregados a partir de
artefatos oficiais versionados; não há valores fiscais implícitos.

## Desenvolvimento

```bash
composer install
composer test
composer analyse
composer audit
```

Nunca adicione PFX/P12, senhas, chaves privadas, XMLs reais ou tokens ao
repositório. Fixtures devem usar dados integralmente sintéticos.

