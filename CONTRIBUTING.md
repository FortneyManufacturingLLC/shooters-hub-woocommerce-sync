# Contributing to shooters-hub-woocommerce-sync

Use an isolated topic branch and one owner per change. Link the issue or requirement IDs in the PR. Include the tested revision, checks, evidence, remaining gaps and AI assistance. Obtain non-author review. Keep deployments separate.

Read the [contributor facts](https://github.com/FortneyManufacturingLLC/engineering-standards/tree/78dac5facf5dd185f10042ebbaacee110ac0048b/contributors), [agent guidance](https://github.com/FortneyManufacturingLLC/engineering-standards/blob/78dac5facf5dd185f10042ebbaacee110ac0048b/templates/contributor/AGENTS.md), [SRS and decision rules](https://github.com/FortneyManufacturingLLC/engineering-standards/blob/78dac5facf5dd185f10042ebbaacee110ac0048b/standards/srs/standard.md) and [project requirements](docs/SRS.md).

## Checks

For code changes use the repository dependencies and run PHP syntax checks with php -l on each changed PHP file, then run a synthetic store fixture with sample products in a disposable WooCommerce installation.

From the project root with Python 3.12 and a clean sibling checkout of engineering-standards at `78dac5facf5dd185f10042ebbaacee110ac0048b`, run the following. Regenerate by dropping the final check flag and inspect the diff before committing.

```sh
python ../engineering-standards/scripts/validate_srs.py --profile compact docs/SRS.md
python ../engineering-standards/scripts/srs_report.py --profile compact docs/SRS.md --manifest-out docs/srs-manifest.json --health-out docs/srs-health.md --evidence-out docs/srs-evidence.md --index-out docs/srs-index.md --check
```

## Reporting and rights

Report security or safety concerns privately to the repository administrators. Keep sensitive examples out of issues. Contributors retain copyright and contribute under the applicable repository or area terms. Preserve notices. Where terms are unspecified, confirm rights with the owner before redistribution. SRS templates derive from [Fortney engineering standards](https://github.com/FortneyManufacturingLLC/engineering-standards/tree/78dac5facf5dd185f10042ebbaacee110ac0048b/templates/srs) under CC BY-SA 4.0 and are adapted for this project.
