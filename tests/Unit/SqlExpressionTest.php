<?php

declare(strict_types=1);

namespace Kaveraa\UnaccentSearch\Tests\Unit;

use Kaveraa\UnaccentSearch\Mode;
use Kaveraa\UnaccentSearch\Normalizer;
use Kaveraa\UnaccentSearch\SqlExpression;
use PHPUnit\Framework\TestCase;

final class SqlExpressionTest extends TestCase
{
    protected function tearDown(): void
    {
        Normalizer::reset();
    }

    public function test_mysql_utilise_cast_char(): void
    {
        $sql = SqlExpression::wrap('`name`', SqlExpression::MYSQL);

        self::assertStringContainsString('LOWER(CAST(`name` AS CHAR))', $sql);
        self::assertStringContainsString("'é', 'e'", $sql);
        self::assertSame(count(Normalizer::DEFAULT_REPLACEMENTS), substr_count($sql, 'REPLACE('));
    }

    public function test_postgresql_utilise_cast_text(): void
    {
        self::assertStringContainsString('LOWER(CAST("name" AS TEXT))', SqlExpression::wrap('"name"', SqlExpression::POSTGRESQL));
    }

    public function test_postgresql_remplace_aussi_les_majuscules(): void
    {
        // LOWER() does not change 'É' under the C locale
        $sql = SqlExpression::wrap('"name"', SqlExpression::POSTGRESQL);

        self::assertStringContainsString("'É', 'e'", $sql);
        self::assertStringContainsString("'Œ', 'oe'", $sql);
        self::assertStringNotContainsString("'SS'", $sql);
        self::assertStringNotContainsString("'É'", SqlExpression::wrap('`name`', SqlExpression::MYSQL));
    }

    public function test_sqlite_utilise_la_fonction_php_sans_replace(): void
    {
        // Nested REPLACE() cause "parser stack overflow" on SQLite < 3.46
        self::assertSame('unaccent_search(CAST("name" AS TEXT))', SqlExpression::wrap('"name"', SqlExpression::SQLITE));
    }

    public function test_les_apostrophes_sont_echappees(): void
    {
        // Typographic apostrophe (U+2019) replaced by a simple apostrophe
        Normalizer::extend(["\u{2019}" => "'"]);

        self::assertStringContainsString("'\u{2019}', ''''", SqlExpression::wrap('`name`', SqlExpression::MYSQL));
    }

    public function test_base_non_supportee(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('sqlsrv');

        SqlExpression::wrap('[name]', 'sqlsrv');
    }

    public function test_mode_resolve_accepte_l_enum_ou_sa_valeur_texte(): void
    {
        self::assertSame(Mode::Contains, Mode::resolve('contains'));
        self::assertSame(Mode::StartsWith, Mode::resolve('starts_with'));
        self::assertSame(Mode::EndsWith, Mode::resolve('ends_with'));
        self::assertSame(Mode::Exact, Mode::resolve('exact'));
        self::assertSame(Mode::Exact, Mode::resolve(Mode::Exact));
    }

    public function test_mode_resolve_refuse_une_valeur_inconnue(): void
    {
        $this->expectException(\ValueError::class);

        Mode::resolve('anywhere');
    }
}
