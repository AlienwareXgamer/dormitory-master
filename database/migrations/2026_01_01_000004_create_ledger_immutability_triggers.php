<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateLedgerImmutabilityTriggers extends Migration
{
    public function up()
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::unprepared("
                CREATE TRIGGER prevent_finalized_invoice_delete
                BEFORE DELETE ON invoices
                FOR EACH ROW
                WHEN OLD.finalized_at IS NOT NULL
                BEGIN
                    SELECT RAISE(ABORT, 'Immutable ledger: finalized invoices cannot be deleted.');
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER prevent_approved_payment_delete
                BEFORE DELETE ON payment_proofs
                FOR EACH ROW
                WHEN OLD.status = 'APPROVED'
                BEGIN
                    SELECT RAISE(ABORT, 'Immutable ledger: approved payments cannot be deleted.');
                END;
            ");
        } elseif ($driver === 'mysql') {
            DB::unprepared("
                CREATE TRIGGER prevent_finalized_invoice_delete
                BEFORE DELETE ON invoices
                FOR EACH ROW
                BEGIN
                    IF OLD.finalized_at IS NOT NULL THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Immutable ledger: finalized invoices cannot be deleted.';
                    END IF;
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER prevent_approved_payment_delete
                BEFORE DELETE ON payment_proofs
                FOR EACH ROW
                BEGIN
                    IF OLD.status = 'APPROVED' THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Immutable ledger: approved payments cannot be deleted.';
                    END IF;
                END;
            ");
        }
    }

    public function down()
    {
        $driver = DB::getDriverName();
        if (in_array($driver, ['sqlite', 'mysql'], true)) {
            DB::unprepared('DROP TRIGGER IF EXISTS prevent_finalized_invoice_delete;');
            DB::unprepared('DROP TRIGGER IF EXISTS prevent_approved_payment_delete;');
        }
    }
}
