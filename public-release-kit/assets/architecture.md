# Architecture (Public View)

Pocket CMS architecture (high-level):

1. Compatibility and Infrastructure Layer
2. Pocket CMS Runtime Layer
3. Admin UX and Policy Layer
4. Business Modules

```text
+--------------------------+
|      Business Modules    |
+------------+-------------+
             |
+------------v-------------+
| Pocket CMS Runtime Layer |
| - Module Convention      |
| - Menu Governance        |
| - Security Policy Hooks  |
| - Admin UX Consistency   |
+------------+-------------+
             |
+------------v-------------+
| Compatibility + Infra    |
| - Content model bridge   |
| - User/permission bridge |
| - Plugin API bridge      |
+--------------------------+
```

Notes:

- Runtime layer stays compatible with existing capability and admin menu models.
- Business modules can remain private while runtime conventions are public.

## Next-Gen WP Layer (Positioning)

Pocket CMS can be positioned as a next-generation WordPress admin layer:

1. It does not replace WordPress core.
2. It upgrades plugin-stacking workflows into a governed CMS runtime model.
3. It centralizes admin UX, security policy, and module lifecycle governance.

## Technical Advantages

1. Governance-first architecture: menu, policy, and capability controls are unified.
2. Consistent admin UX: reduced learning and operation overhead.
3. Security baseline at platform layer: entry policy, throttling, lockout, auditing.
4. Repeatable delivery: module assembly replaces one-off plugin patchwork.
5. Clear product boundaries: public runtime concepts + private business modules.

## Boundary Statement

Pocket CMS is a CMS governance and delivery layer with full compatibility to WordPress ecosystem capabilities and common interfaces.
Its innovation focus is runtime governance, not low-level engine replacement.
