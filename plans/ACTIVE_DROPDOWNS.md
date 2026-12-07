# Active status for reference-table dropdowns

These reference tables use `is_active` as a soft-delete flag:

- `input_dir`
- `maintainance_co`
- `dir1_output`
- `dir2_output`
- `device_model`
- `device_type`

## Dropdown rule

Every dropdown populated from one of these tables must include only rows where
`is_active = 1`. For a dependent dropdown, keep its parent filter and add the
active filter (for example, a model dropdown uses both `Type_ID = ...` and
`is_active = 1`, and also requires the selected type to be active). A
subdepartment dropdown must also have an active parent department. Apply the
same rule to dropdowns rendered by PHP helpers,
AJAX endpoints, and edit forms.

Use `selectView()` or `selectView_onChange()` when possible; both helpers filter
these tables to active rows. Queries that build dropdowns directly must add the
active condition themselves.

## Save validation

Do not rely on a dropdown being the only validation. Before inserting or
updating a record that refers to one of these tables, verify that the submitted
ID still exists and is active. This prevents stale or manually altered requests
from saving inactive references.

## Schema prerequisite

Each listed table must have:

```sql
is_active TINYINT(1) NOT NULL DEFAULT 1
```

For an existing database, inspect its columns first and run only the missing
`ALTER TABLE` statements from `activation_migration.sql`. Do not rerun an
`ALTER TABLE ... ADD COLUMN` for a column that already exists.

## Supply inventory destination

On the device-supply page, new devices go to the administration warehouse
(`dir1_output.Dir1_ID = 24`, `dir2_output.Dir2_ID = 436`) and used devices go
to the same main warehouse with `dir2_output.Dir2_ID = 437`. Keep the condition
selection explicit and verify both destination records are active before
inserting devices.

## Issue-from-stock selection

On the regular device-issue page, the issuing user selects whether the device
comes from the new stock (`Dir1_ID = 24`, `Dir2_ID = 436`) or used stock
(`Dir1_ID = 24`, `Dir2_ID = 437`). Type, model, and serial-number dropdowns
must show only active-reference devices currently in that selected stock with
`state = 0`. Before issuing, the save handler must verify that the selected
serial number still belongs to that exact stock and that the receiving
department and subdepartment are active.
