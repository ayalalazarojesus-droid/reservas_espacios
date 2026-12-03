-- Esquema SQLite para una base nueva. Los datos de demostración se cargan con php artisan db:seed.
PRAGMA foreign_keys = ON;
BEGIN TRANSACTION;

CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

CREATE INDEX "sessions_user_id_index" on "sessions" ("user_id");

CREATE INDEX "sessions_last_activity_index" on "sessions" ("last_activity");

CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

CREATE INDEX "cache_expiration_index" on "cache" ("expiration");

CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

CREATE INDEX "cache_locks_expiration_index" on "cache_locks" ("expiration");

CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

CREATE INDEX "jobs_queue_index" on "jobs" ("queue");

CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" varchar not null, "queue" varchar not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

CREATE INDEX "failed_jobs_connection_queue_failed_at_index" on "failed_jobs" ("connection", "queue", "failed_at");

CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs" ("uuid");

CREATE TABLE "passkeys" ("id" integer primary key autoincrement not null, "user_id" integer not null, "name" varchar not null, "credential_id" varchar not null, "credential" text not null, "last_used_at" datetime, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);

CREATE INDEX "passkeys_user_id_index" on "passkeys" ("user_id");

CREATE UNIQUE INDEX "passkeys_credential_id_unique" on "passkeys" ("credential_id");

CREATE TABLE "teams" ("id" integer primary key autoincrement not null, "name" varchar not null, "slug" varchar not null, "is_personal" tinyint(1) not null default '0', "created_at" datetime, "updated_at" datetime, "deleted_at" datetime);

CREATE UNIQUE INDEX "teams_slug_unique" on "teams" ("slug");

CREATE TABLE "team_members" ("id" integer primary key autoincrement not null, "team_id" integer not null, "user_id" integer not null, "role" varchar not null, "created_at" datetime, "updated_at" datetime, foreign key("team_id") references "teams"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade);

CREATE UNIQUE INDEX "team_members_team_id_user_id_unique" on "team_members" ("team_id", "user_id");

CREATE TABLE "team_invitations" ("id" integer primary key autoincrement not null, "code" varchar not null, "team_id" integer not null, "email" varchar not null, "role" varchar not null, "invited_by" integer not null, "expires_at" datetime, "accepted_at" datetime, "created_at" datetime, "updated_at" datetime, foreign key("team_id") references "teams"("id") on delete cascade, foreign key("invited_by") references "users"("id") on delete cascade);

CREATE UNIQUE INDEX "team_invitations_code_unique" on "team_invitations" ("code");

CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "two_factor_secret" text, "two_factor_recovery_codes" text, "two_factor_confirmed_at" datetime, "current_team_id" integer, "tipo" varchar not null default 'cliente', foreign key("current_team_id") references "teams"("id") on delete set null);

CREATE UNIQUE INDEX "users_email_unique" on "users" ("email");

CREATE TABLE "espacios" ("id" integer primary key autoincrement not null, "nombre" varchar not null, "tipo" varchar not null, "capacidad" integer not null, "ubicacion" varchar not null, "tarifa" numeric not null default '0', "estado" varchar not null default 'Disponible', "created_at" datetime, "updated_at" datetime, "hora_apertura" time not null default '08:00', "hora_cierre" time not null default '20:00', "deleted_at" datetime);

CREATE TABLE "reservas" ("id" integer primary key autoincrement not null, "user_id" integer not null, "espacio_id" integer not null, "fecha" date not null, "hora_inicio" time not null, "hora_fin" time not null, "personas" integer not null, "observacion" varchar, "estado" varchar not null default 'Pendiente', "created_at" datetime, "updated_at" datetime, "tarifa_hora" numeric, foreign key("user_id") references "users"("id") on delete cascade, foreign key("espacio_id") references "espacios"("id") on delete cascade);

CREATE INDEX "reservas_espacio_id_estado_fecha_index" on "reservas" ("espacio_id", "estado", "fecha");

CREATE TABLE "pagos" ("id" integer primary key autoincrement not null, "reserva_id" integer not null, "importe_centimos" integer not null, "estado" varchar not null, "created_at" datetime, "updated_at" datetime, foreign key("reserva_id") references "reservas"("id") on delete restrict);

CREATE UNIQUE INDEX "pagos_reserva_id_unique" on "pagos" ("reserva_id");

INSERT INTO migrations (migration, batch) VALUES ('0001_01_01_000000_create_users_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('0001_01_01_000001_create_cache_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('0001_01_01_000002_create_jobs_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('2024_01_01_000000_create_passkeys_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('2025_08_14_170933_add_two_factor_columns_to_users_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('2026_01_27_000001_create_teams_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('2026_01_27_000002_add_current_team_id_to_users_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('2026_11_05_221058_add_tipo_to_users_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('2026_11_19_000001_create_espacios_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('2026_11_19_000002_create_reservas_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('2026_11_19_230000_add_horario_to_espacios_table', 1);
INSERT INTO migrations (migration, batch) VALUES ('2026_12_03_000001_completar_reservas_y_pagos', 1);
COMMIT;
