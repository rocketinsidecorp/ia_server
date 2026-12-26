# Moving ~/projects to the rocket server: verification report (2026-12-19)

Source: `~/projects` on the Mac (47 GB, 121 entries). Destination: `bonjorno@192.168.1.58:/home/bonjorno/projects` (same layout).
The server's `/srv/software-factory` was not touched.

## Result

- **121 of 121 entries verified**: every copied file and folder matches the Mac (path, type and size; 0 missing, 0 extra, 0 different).
  Copied: 834,857 files, 36.40 GB. Left out: 11.90 GB (worktrees, logs, node_modules, .venv, build outputs, caches, .DS_Store).
- **51 of 51 git repos pass `git fsck`** on the server (40 top-level, 11 nested), with a clean `git status` (0 changes).
- **Only `main`, `hmg` and `dev` remain as branches** on the server, as the owner asked. Everything else
  (401 branches not merged into main/hmg/dev, stashes, remote-tracking branches) is in one `.bundle` per repo under
  `~/projects/_branches-arquivadas-2026-12-19/` (246M, 22 bundles). Every bundle passes `git bundle verify`, and a check against
  the Mac originals found all 401 unmerged branches and stashes inside them at the exact same commit (0 missing).

## What was done, in order

1. **All work committed** (owner: "garanta que tudo esteja commitado"). 48 working trees had changes. Each got one commit
   `wip: snapshot before moving projects to the rocket server (2026-12-19)` on its own branch (`--no-verify`, no AI trailer).
   This covered the repos, their linked worktrees (`.claude/worktrees/*`, `ri-*`, `rocket-inside-legal`,
   `~/.codex/worktrees/t-030`) and the nested repos. A detached worktree in rocket-inside-website got the branch `wip/detached-a9f65590-2026-12-19`.
   Secret files were kept out of git: only `my_fitness/apps/web/.env.local`, which was still copied as a plain file.
   WorkProofly, pentest and prevlist had no commits at all, so they got their first commit on `main`.
2. **Nothing merged automatically** (owner chose the bundle option). For repos without main/hmg/dev, `main` was created on the
   current branch: `cofre` (phase-8/hardening) and `email-server` (claude/stalwart-mail-docker-vps-x4m0gp).
3. **Copy**: a tar stream over ssh, driven by an explicit file list (the Mac has only openrsync). Excluded:
   - git worktrees (`.claude/worktrees/`, `.worktrees/`, any folder whose `.git` is a file, plus the 6 top-level worktrees `ri-*` and `rocket-inside-legal`);
   - `*.log` and `logs/` (but never `.git/logs`, which is git history);
   - `node_modules`, `.venv`/`venv`, `__pycache__`, `dist`, `build`, `target`, `.next`, `coverage`, `.turbo`, `.cache`, `ms-playwright`, `test-results`, `playwright-report`, `.pytest_cache`/`.mypy_cache`/`.ruff_cache`, `.DS_Store`.

   Two exceptions: files tracked by git inside those folders were kept, and 65 `build`/`dist`/`coverage` folders that sit
   **outside** any git repo were kept (339 MB), because nothing can regenerate them: the old WordPress backup in
   `rocket_inside/bkp-siteantigo`, rendered YouTube builds in `aurea-docs-comercial`, and coverage evidence in `aurea-proofs`.
4. **Verification of the copy**: each entry was compared to a manifest made on the Mac. Git state (all refs, HEAD, stash count,
   `git status`) was identical in all 51 repos before pruning, apart from the two cases under "Notes".
5. **Prune on the server**: for each repo, bundle the non-main/hmg/dev refs, verify the bundle, check out `dev` (else `main`)
   if HEAD was on another branch, delete the other branches, stashes, remote-tracking branches and stale worktree metadata,
   expire the reflogs, `git gc`, verify the bundle again, `git fsck`.

## How to get an archived branch back

```bash
cd ~/projects/<repo>
git bundle list-heads ~/projects/_branches-arquivadas-2026-12-19/<repo>.bundle
git fetch ~/projects/_branches-arquivadas-2026-12-19/<repo>.bundle 'refs/heads/<branch>:refs/heads/<branch>'
```

Nested repos use `__` in the bundle name (for example `encanto-secreto__web.bundle`). Stashes are stored as `refs/archive/stash-N`.
The bundles are thin: they rely on the commits that `main`/`hmg`/`dev` already have, so do not delete those branches.
"refs=X" in the table below counts only the refs that hold commits not already in main/hmg/dev. Branches that were already merged were deleted without needing a bundle.

## Notes

- **Working trees changed on the server** where HEAD was on another branch: OpusFiber, rocket-inside-website, wise_build_api,
  smart_build_api, match_app, forge-go, wise_nf, cofre, email-server, encanto-secreto/mobile and /web, and two scratch clones
  inside sentrius-cto-guard. The server now has `dev` (or `main`) checked out; the previous branch and its WIP commit are in the bundle.
- **Unicode file names**: two logo PDFs in rocket-inside-website were stored by macOS in decomposed form. They were renamed on the server to the composed name git tracks; status is now clean.
- **Git LFS**: `my_game` uses LFS and the server has no `git-lfs`. The files were copied, but run `sudo apt install git-lfs` before working there.
- **Global gitignore**: the Mac ignores `**/.claude/settings.local.json` through `~/.config/git/ignore`; the server has no such file, so that file can show as untracked there (for example in cofre).
- **Other refs kept**: non-branch refs such as `healthcare_audit`'s `refs/codex/turn-diffs/...` (Codex checkpoints) and tags were left as they were.
- **One folder name contains a newline** (`sentrius-fechamento-core/m00/proofs-r6/new/web/app/(marketing)/parceiros/inscricao/sign-up-form.test.tsx<newline>web`). It was copied and verified.
- **Active sessions**: when the copy was made, 3 Claude sessions had `aurea_app` as their working folder. It did not change during the copy, but it must be checked again right before deleting it from the Mac.
- **`~/.codex/worktrees/*/healthcare_audit`** (6 Codex worktrees outside ~/projects) will stop working once the Mac's healthcare_audit is gone. Their branches are in healthcare_audit.bundle (t-030 got a WIP commit).

## Per project

| Project | Size on Mac | Copied | Copy check | Git on server | Notes |
|---|---|---|---|---|---|
| .tool-versions | 4 KB | 1 files, 0 KB | OK | - |  |
| 31-w3-m312-verbose.txt | 25 KB | 1 files, 22 KB | OK | - |  |
| _arquivo-0611 | 1.03 GB | 8906 files, 1.02 GB | OK | - |  |
| _arquivo-github-2026-11 | 993.2 MB | 3560 files, 982.6 MB | OK | - | excluded 0 KB |
| _arquivo-worktrees-2026-12-03 | 92.9 MB | 9 files, 92.8 MB | OK | - |  |
| _backups-2026-10-23 | 797.6 MB | 4 files, 797.6 MB | OK | - |  |
| _tools | 9.5 MB | 3 files, 4 KB | OK | - | excluded 9.2 MB |
| ai-control-plane | 4.7 MB | 958 files, 1.7 MB | OK | fsck ok; branches: dev; HEAD dev; status 0 changes |  |
| american-dream-navigator | 1.7 MB | 143 files, 1.3 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes |  |
| aurea-ai-gateway | 31.1 MB | 114 files, 1.4 MB | OK | - | excluded 27.2 MB |
| aurea-anexos-socias | 9.9 MB | 93 files, 9.7 MB | OK | - |  |
| aurea-briefs | 13.2 MB | 186 files, 4.6 MB | OK | - | excluded 7.8 MB |
| aurea-docs-advogadas | 225.3 MB | 1433 files, 211.3 MB | OK | - | excluded 10.9 MB |
| aurea-docs-comercial | 1.61 GB | 4696 files, 1.49 GB | OK | - | 3 build/dist dirs kept (not in git); excluded 110.1 MB |
| aurea-dra-aurea-da00 | 950 KB | 35 files, 873 KB | OK | - |  |
| aurea-eval-173 | 3.7 MB | 146 files, 3.3 MB | OK | - | excluded 9 KB |
| aurea-eval-cda | 1.2 MB | 133 files, 910 KB | OK | - |  |
| aurea-eval-cda-r30 | 176 KB | 30 files, 121 KB | OK | - |  |
| aurea-eval-cda-saidas | 5.3 MB | 159 files, 4.9 MB | OK | - | excluded 26 KB |
| aurea-eval-gabaritos | 1.7 MB | 36 files, 1.7 MB | OK | - |  |
| aurea-export-hmg-testers-1211-0312 | 520.9 MB | 1809 files, 1.01 GB | OK | - | excluded 47 KB |
| aurea-front | 11.8 MB | 601 files, 6.5 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | WIP commit x1; excluded 3.7 MB |
| aurea-prompts-export | 909 KB | 45 files, 795 KB | OK | - |  |
| aurea-proofs | 2.85 GB | 86383 files, 2.55 GB | OK | - | 3 build/dist dirs kept (not in git); excluded 101.3 MB |
| aurea-reviews | 580.9 MB | 2248 files, 34.3 MB | OK | - | excluded 533.2 MB |
| aurea-worktrees-backup-1512 | 328 KB | 15 files, 68 KB | OK | - | excluded 202 KB |
| aurea360-prep | 504 KB | 3 files, 502 KB | OK | - |  |
| aurea_app | 7.22 GB | 116560 files, 2.10 GB | OK | fsck ok; branches: dev hmg main; HEAD dev; status 0 changes | bundle 167 refs (ok); nested repo .codex_hmg_qa: fsck ok, dev, bundle 2 refs; WIP commit x3; excluded 4.62 GB |
| autosales | 7.9 MB | 511 files, 4.3 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | excluded 1.2 MB |
| avioes | 216.3 MB | 15004 files, 175.0 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | excluded 956 KB |
| cofre | 3.5 MB | 409 files, 2.5 MB | OK | fsck ok; branches: main; HEAD main; status 1 changes | WIP commit x1 |
| conecta-pro | 1.35 GB | 26326 files, 1.12 GB | OK | fsck ok; branches: dev hmg main; HEAD dev; status 0 changes | bundle 4 refs (ok); WIP commit x1; excluded 108.9 MB |
| construction-enterprise-frontend | 1.1 MB | 185 files, 617 KB | OK | - | excluded 10 KB |
| core-point-view | 4.5 MB | 375 files, 3.5 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | WIP commit x1 |
| creator-ia | 11.3 MB | 986 files, 8.6 MB | OK | fsck ok; branches: dev hmg main; HEAD main; status 0 changes | excluded 10 KB |
| credit_crm | 327.8 MB | 685 files, 149.0 MB | OK | fsck ok; branches: dev main; HEAD dev; status 0 changes | WIP commit x1; excluded 147.5 MB |
| email-server | 1.7 MB | 74 files, 1.5 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes |  |
| encanto-secreto | 1.87 GB | 10738 files, 1.28 GB | OK | - | nested repo backoffice: fsck ok, dev hmg main; nested repo mobile: fsck ok, dev hmg main, bundle 2 refs; nested repo web: fsck ok, dev hmg main, bundle 2 refs; WIP commit x3; excluded 433.4 MB |
| exp8.out | 4 KB | 1 files, 1 KB | OK | - |  |
| fazivo-mobile | 1.93 GB | 10137 files, 1.30 GB | OK | fsck ok; branches: dev hmg main; HEAD dev; status 0 changes | WIP commit x1; excluded 464.0 MB |
| forge-go | 37.3 MB | 1940 files, 31.9 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | bundle 12 refs (ok) |
| gerador_banners | 3.33 GB | 1828 files, 2.20 GB | OK | - | excluded 1.11 GB |
| go-api | 57 KB | 13 files, 14 KB | OK | - |  |
| golang-course | 0 KB | 0 files, 0 KB | OK | - |  |
| guide-of-trip | 1.46 GB | 10355 files, 1.26 GB | OK | fsck ok; branches: dev hmg main; HEAD main; status 0 changes | bundle 9 refs (ok); WIP commit x1; excluded 162.4 MB |
| healthcare_audit | 1.79 GB | 14899 files, 1.21 GB | OK | fsck ok; branches: dev hmg main; HEAD dev; status 0 changes | bundle 575 refs (ok); WIP commit x1; excluded 486.4 MB |
| heavy-run | 45 KB | 7 files, 28 KB | OK | - |  |
| ia_cortes | 206.1 MB | 4440 files, 193.5 MB | OK | fsck ok; branches: dev hmg main; HEAD main; status 0 changes | bundle 1 refs (ok); excluded 6 KB |
| kyc | 971 KB | 59 files, 850 KB | OK | - |  |
| labs-auction-goexpert | 389 KB | 84 files, 124 KB | OK | fsck ok; branches: main; HEAD main; status 0 changes |  |
| mac-cleaner-cli | 6.7 MB | 155 files, 6.3 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | bundle 16 refs (ok) |
| match_app | 70.1 MB | 1036 files, 63.7 MB | OK | fsck ok; branches: dev hmg main; HEAD dev; status 0 changes | bundle 10 refs (ok); WIP commit x1; excluded 785 KB |
| mesadeanalise-site | 20 KB | 4 files, 10 KB | OK | - |  |
| my_fitness | 47.9 MB | 376 files, 37.7 MB | OK | fsck ok; branches: main; HEAD main; status 1 changes | WIP commit x1; excluded 10 KB |
| my_game | 26.2 MB | 1413 files, 22.3 MB | OK | fsck ok; branches: dev; HEAD dev; status 0 changes |  |
| MyHarness | 161.7 MB | 283 files, 18.0 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | WIP commit x1; excluded 123.5 MB |
| OpusFiber | 110.8 MB | 2449 files, 85.7 MB | OK | fsck ok; branches: dev hmg main; HEAD dev; status 8 changes | bundle 60 refs (ok); WIP commit x3; excluded 21.3 MB |
| pentest | 639 KB | 149 files, 568 KB | OK | fsck ok; branches: main; HEAD main; status 0 changes | WIP commit x1 |
| prevlist | 355.4 MB | 20390 files, 285.5 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | nested repo .codex_hmg_qa: fsck ok, dev, bundle 2 refs; WIP commit x1; excluded 5.6 MB |
| pro-conexao | 506.2 MB | 1764 files, 21.1 MB | OK | fsck ok; branches: dev hmg main; HEAD dev; status 0 changes | bundle 2 refs (ok); WIP commit x1; excluded 366.5 MB |
| propostas | 2.1 MB | 11 files, 2.1 MB | OK | - |  |
| rate_limiter | 279 KB | 66 files, 56 KB | OK | fsck ok; branches: main; HEAD main; status 0 changes |  |
| ri-docs-fiscal-ecossistema | 110.4 MB | not copied | - | worktree of rocket-inside-website | git worktree (excluded); its branch + WIP commit are in rocket-inside-website.bundle |
| ri-gtm-m-mascaras | 113.1 MB | not copied | - | worktree of rocket-inside-website | git worktree (excluded); its branch + WIP commit are in rocket-inside-website.bundle |
| ri-gtm-s-sim | 111.9 MB | not copied | - | worktree of rocket-inside-website | git worktree (excluded); its branch + WIP commit are in rocket-inside-website.bundle |
| ri-onda8 | 113.4 MB | not copied | - | worktree of rocket-inside-website | git worktree (excluded); its branch + WIP commit are in rocket-inside-website.bundle |
| ri-prod | 1.0 MB | not copied | - | worktree of rocket-inside-website | git worktree (excluded); its branch + WIP commit are in rocket-inside-website.bundle |
| rocket-inside-legal | 110.2 MB | not copied | - | worktree of rocket-inside-website | git worktree (excluded); its branch + WIP commit are in rocket-inside-website.bundle |
| rocket-inside-marketing | 6.4 MB | 5 files, 6.3 MB | OK | - |  |
| rocket-inside-website | 573.6 MB | 5207 files, 456.2 MB | OK | fsck ok; branches: dev hmg main; HEAD dev; status 0 changes | bundle 62 refs (ok); WIP commit x2; excluded 97.5 MB |
| rocket_inside | 1.38 GB | 37981 files, 1.15 GB | OK | - | 54 build/dist dirs kept (not in git); excluded 126.7 MB |
| rust-forge | 13.5 MB | 2440 files, 5.5 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | bundle 46 refs (ok); WIP commit x1 |
| seguranca-2026-10-23 | 1.28 GB | 47 files, 1.28 GB | OK | - | excluded 8 KB |
| sentrius-audit-2026-11-07 | 51.3 MB | 4194 files, 42.5 MB | OK | - | excluded 15 KB |
| sentrius-audit-2026-11-18 | 536.7 MB | 37900 files, 445.3 MB | OK | - | nested repo a19-review/run: fsck ok, main; WIP commit x1; excluded 6.4 MB |
| sentrius-audit111 | 596.3 MB | 40707 files, 489.1 MB | OK | - | nested repo evidence/waveR3/oop/card-src: fsck ok, main; WIP commit x1; excluded 15.2 MB |
| sentrius-auditoria-cto-2026-11-20 | 9.7 MB | 72 files, 2.7 MB | OK | - | excluded 6.8 MB |
| sentrius-auditoria-independente-2026-11-18 | 12.7 MB | 153 files, 5.1 MB | OK | - | excluded 7.1 MB |
| sentrius-aurea-study | 64.9 MB | 5712 files, 52.0 MB | OK | - |  |
| sentrius-cto-2026-11-05 | 76.6 MB | 139 files, 75.0 MB | OK | - | excluded 1.2 MB |
| sentrius-cto-audit-2026-11-11 | 327.9 MB | 534 files, 86.5 MB | OK | - | excluded 239.8 MB |
| sentrius-cto-guard-2026-11-11 | 74.7 MB | 1082 files, 71.1 MB | OK | - | nested repo review-work-repos/sentrius-merge-x/work: fsck ok, main, bundle 2 refs; nested repo review-work-repos/work: fsck ok, dev, bundle 5 refs |
| sentrius-diferenciais-2026-11 | 721 KB | 22 files, 676 KB | OK | - |  |
| sentrius-doublecheck-2026-11-12 | 397.0 MB | 895 files, 245.4 MB | OK | - | excluded 148.7 MB |
| sentrius-doublecheck-2026-12-07 | 348.6 MB | 19646 files, 261.2 MB | OK | - | excluded 42.0 MB |
| sentrius-fechamento-core | 5.24 GB | 66848 files, 4.08 GB | OK | - | 3 build/dist dirs kept (not in git); excluded 1.00 GB |
| sentrius-fix-trilho-2026-11-11 | 4.1 MB | 226 files, 3.5 MB | OK | - | excluded 1 KB |
| sentrius-fluxogramas-2026-11-24 | 3.6 MB | 10 files, 2.6 MB | OK | - | 1 build/dist dirs kept (not in git); excluded 899 KB |
| sentrius-hmg-2026-10-29 | 24.7 MB | 269 files, 21.0 MB | OK | - | excluded 2.6 MB |
| sentrius-infinitepay-prefill | 16.9 MB | 170 files, 16.2 MB | OK | - | excluded 191 KB |
| sentrius-landing-e2e-2026-11-26 | 33.0 MB | 1 files, 2 KB | OK | - | excluded 33.0 MB |
| sentrius-lgpd-2026-11-30 | 130.7 MB | 10350 files, 108.2 MB | OK | - |  |
| sentrius-local-2026-11-09 | 291.5 MB | 21957 files, 233.0 MB | OK | - | excluded 9.2 MB |
| sentrius-marca-inpi-2026-11-26 | 221 KB | 6 files, 213 KB | OK | - |  |
| sentrius-merge-2026-10-22 | 264.4 MB | 833 files, 254.8 MB | OK | - | excluded 6.8 MB |
| sentrius-night-2026-11-11 | 7.0 MB | 191 files, 5.7 MB | OK | - | excluded 718 KB |
| sentrius-nsp-piloto-2026-11-15 | 3.7 MB | 285 files, 2.9 MB | OK | - | excluded 1 KB |
| sentrius-onda0-2026-11-19 | 661.6 MB | 26854 files, 591.9 MB | OK | - | excluded 8.9 MB |
| sentrius-ops-2026-10-29 | 1.12 GB | 32563 files, 819.6 MB | OK | - | excluded 221.9 MB |
| sentrius-p02bx-review | 582.1 MB | 38322 files, 493.6 MB | OK | - | nested repo r2/run: fsck ok, main; nested repo r3/run: fsck ok, main; WIP commit x1; excluded 3.2 MB |
| sentrius-p02bx-wt | 1.4 MB | 25 files, 1.3 MB | OK | - | excluded 31 KB |
| sentrius-parceiros-plano | 29.5 MB | 261 files, 27.4 MB | OK | - | excluded 1.2 MB |
| sentrius-reconciliacao-2026-11-18 | 1.9 MB | 73 files, 1.7 MB | OK | - |  |
| sentrius-validacao-2026-12-16 | 38.6 MB | 2296 files, 17.8 MB | OK | - | excluded 15.2 MB |
| sentrius-veracidade-2026-11-13 | 1.74 GB | 40978 files, 1.59 GB | OK | - | excluded 58.4 MB |
| sentrius-worktree-cleanup-2026-12-15 | 20 KB | 4 files, 3 KB | OK | - | excluded 0 KB |
| shorts | 2.08 GB | 839 files, 1.69 GB | OK | fsck ok; branches: main; HEAD main; status 0 changes | WIP commit x1; excluded 365.8 MB |
| skyward-ventures | 2.8 MB | 143 files, 2.4 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes |  |
| SlicerMcp | 61 KB | 12 files, 36 KB | OK | - |  |
| smart_build_api | 99.6 MB | 1556 files, 64.1 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | bundle 23 refs (ok); WIP commit x1; excluded 8.1 MB |
| stress-test | 164 KB | 38 files, 35 KB | OK | fsck ok; branches: main; HEAD main; status 0 changes |  |
| Union | 10.6 MB | 1469 files, 6.5 MB | OK | fsck ok; branches: dev hmg main; HEAD main; status 0 changes | bundle 2 refs (ok) |
| videosYT | 135.2 MB | 66 files, 135.0 MB | OK | - |  |
| vite-cve-2026-140097 | 5.2 MB | 230 files, 2.4 MB | OK | - | 1 build/dist dirs kept (not in git); excluded 1.9 MB |
| voiceclip | 462.6 MB | 332 files, 313.2 MB | OK | fsck ok; branches: main; HEAD main; status 0 changes | WIP commit x1; excluded 145.4 MB |
| wise_build_api | 483.5 MB | 2911 files, 163.0 MB | OK | fsck ok; branches: dev hmg main; HEAD dev; status 132 changes | bundle 110 refs (ok); WIP commit x7; excluded 251.2 MB |
| wise_build_front | 1.01 GB | 66739 files, 820.8 MB | OK | fsck ok; branches: dev hmg main; HEAD main; status 0 changes | excluded 10.8 MB |
| wise_nf | 153.0 MB | 3869 files, 96.4 MB | OK | fsck ok; branches: dev main; HEAD dev; status 0 changes | bundle 3 refs (ok); excluded 41.0 MB |
| wise_nf-ops | 2.1 MB | 30 files, 201 KB | OK | - | excluded 1.8 MB |
| wise_nf-p1-wt | 8 KB | 2 files, 1 KB | OK | - |  |
| WorkProofly | 332 KB | 81 files, 329 KB | OK | fsck ok; branches: main; HEAD main; status 0 changes | WIP commit x1 |

## After the move (2026-12-19, later the same day)

- **Mac**: all of `~/projects` went to the Trash (`~/.Trash/projects-movidos-2026-12-19`), aurea_app included after its sessions ended. Before the move, each entry was checked again against the manifest of the verified copy (0 changes). Around 15:03, 28 entries disappeared from that Trash folder through some action outside this session. All 28 had already been verified on the server.
- **Agent/session folders deleted from the server** (owner: "nao quero mais esse monte de pasta duplicada"): all 33 `sentrius-*`, aurea-proofs, aurea-reviews, aurea-briefs, aurea-eval-173, aurea-eval-cda, aurea-eval-cda-r30, aurea-eval-cda-saidas, aurea-eval-gabaritos, aurea-export-hmg-testers-1211-0312, aurea-worktrees-backup-1512, aurea360-prep, aurea-dra-aurea-da00, aurea-prompts-export, wise_nf-ops, wise_nf-p1-wt and _arquivo-worktrees-2026-12-03 (49 folders).
  Before deleting, every file in them was checked against the git objects of every repo. Their code copies were 64–92% identical to files in `dev`/`hmg`/`main`; the rest was each agent's own documents and evidence.
  The unique text documents (5,786 files: .md, .txt, .tsv, .sql, .patch, .diff, .csv, .yml; no raw evidence, logs or code copies) were saved in `~/arquivo/docs-agentes-2026-12-19.tar.gz` (26 MB, `gzip -t` ok).
- **Old archives** `_arquivo-0611`, `_arquivo-github-2026-11` and `_backups-2026-10-23` were moved to `~/projects/bkp_projects/`.
- **Server `~/projects` now**: 22 GB, 64 entries.
- **Factory panel**: 58 projects registered under Projetos at panel.rocketinside.com (id = folder name in lowercase with hyphens). Not registered: `bkp_projects`, `_branches-arquivadas-2026-12-19`, `_tools`, the empty `golang-course` and loose files.

## Permissions check (server)

- `/home/bonjorno/projects`, `~/arquivo`, `~/projects/_branches-arquivadas-2026-12-19` and `~/projects/bkp_projects` are mode **700**. The bundles and `docs-agentes-2026-12-19.tar.gz` are **600**. `/home/bonjorno` stays 750.
- **168 secret-like files** were found by name only (`.env*`, `*.pem`, `*.key`, `*.p12`/`*.pfx`/`*.jks`/`*.keystore`, `id_rsa*`/`id_ed25519*`, `*credentials*.json`, `secret(s).*`, `.npmrc`, `.netrc`, `.pgpass`, `*.kdbx`, `service-account*.json`). Their group and world permissions were removed (`chmod go-rwx`). Afterwards **0** were group- or world-readable. No file contents were read or printed.
- **0** world-writable entries under `~/projects`.
- The owner's executable bit was left as it was, so `git status` didn't change (checked on aurea_app, healthcare_audit, my_fitness and prevlist).
- Nothing was mounted, symlinked or copied into `/srv/software-factory` or any Docker volume. No project containers or dev servers were started, and no ports were opened.
