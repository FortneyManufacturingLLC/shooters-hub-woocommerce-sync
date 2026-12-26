<!-- SPDX-License-Identifier: CC-BY-SA-4.0 -->

# Vendor catalog synchronization — System Requirements Specification

*(Status: Proposed)*

**Version:** 0.1.0  
**Authors:** Fortney engineering draft (Codex assisted)  
**Reviewers:** Pending non-author review  
**Created:** 2026-12-26  
**Last Updated:** 2026-12-26  

## 1 Purpose & Scope

Convert WooCommerce inventory into vendor listings while preserving source identity and stock history.

## 2 Context & Constraints

This compact profile covers the shared domain handoff only. The baseline is [shooters-hub-woocommerce-sync at 229bef41a](https://github.com/FortneyManufacturingLLC/shooters-hub-woocommerce-sync/tree/229bef41a8c1612c72dfe428696f9f7ff3280517). The proposed behavior below requires separate implementation evidence. Existing application behavior and release authority remain unchanged by this document.

## 3 Requirements

| ID | Priority | Category | Summary | Source / C-IDs | Key Metrics / Verification |
|---|---|---|---|---|---|
| R-WCSYNC-001 | MUST | Contract | Keep the store, public brand and managing accounts distinct. | C1 | Changing a manager leaves the store and brand IDs unchanged. |
| R-WCSYNC-002 | MUST | Contract | Preserve variation identity and pricing independently of the parent product. | C2 | Two variations sharing a parent retain distinct SKUs and prices. |
| R-WCSYNC-003 | MUST | Contract | Handle replay, stock changes and source deletion independently. | C3 | Replaying an import creates no duplicate. Zero stock preserves the listing and a confirmed deletion removes it from active results. |

### 3.1 Requirement Sources & Rationale

| Req ID | Source (issue/discussion/standard) | Rationale (one line) |
|---|---|---|
| R-WCSYNC-001 | C1 · Fortney domain review, 2026-12-26 | Guard the handoff against this regression case — Changing a manager leaves the store and brand IDs unchanged. |
| R-WCSYNC-002 | C2 · Fortney domain review, 2026-12-26 | Guard the handoff against this regression case — Two variations sharing a parent retain distinct SKUs and prices. |
| R-WCSYNC-003 | C3 · Fortney domain review, 2026-12-26 | Guard the handoff against this regression case — Replaying an import creates no duplicate. Zero stock preserves the listing and a confirmed deletion removes it from active results. |

## 4 Acceptance Criteria & Verification

Use synthetic inputs. Preserve fixture versions, outputs and tested commit in the review record. No implementation evidence or waiver is claimed.

| Req ID | Verification Type | Artifact / Location | Pass/Fail Threshold |
|---|---|---|---|
| R-WCSYNC-001 | Test | Planned fixture R-WCSYNC-001 | Changing a manager leaves the store and brand IDs unchanged. |
| R-WCSYNC-002 | Test | Planned fixture R-WCSYNC-002 | Two variations sharing a parent retain distinct SKUs and prices. |
| R-WCSYNC-003 | Test | Planned fixture R-WCSYNC-003 | Replaying an import creates no duplicate. Zero stock preserves the listing and a confirmed deletion removes it from active results. |

### Verification evidence & waivers

| Requirement ID | Priority | Verification | Evidence | Status | Waiver |
|---|---|---|---|---|---|
| `R-WCSYNC-001` | MUST | Test | TBD | planned | — |
| `R-WCSYNC-002` | MUST | Test | TBD | planned | — |
| `R-WCSYNC-003` | MUST | Test | TBD | planned | — |

## 5 Constraints, Risks & Open Issues

Unrecognized inputs can be lost during conversion. Retain source references and review unresolved mappings before publication.

## 6 Options & Decisions

Prefer an additive reader over in-place conversion so that consumers can revert independently. Adoption is pending review.

## 7 Traceability & Conformance

Match each ID to the verification map above. All mandatory rows require linked passing evidence before claiming conformance.

## Change Log

| Date | Summary | Author | PR / Issue |
|---|---|---|---|
| 2026-12-26 | Proposed shared-domain baseline | Codex assisted | Setup review |
