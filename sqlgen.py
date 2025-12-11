#!/usr/bin/env python3
"""
Simple SQL table generator.

Genera una sentencia CREATE TABLE con N columnas todas de tipo VARCHAR
y valor por defecto '50' para cada columna. Diseñado para pegar en MySQL.

Ejemplos:
  python3 sqlgen.py --table clientes --cols 4
  python3 sqlgen.py --table productos --names nombre,descripcion,precio

Opciones:
  --table   Nombre de la tabla (requerido)
  --cols    Número de columnas a crear (si no se indica, se usan los nombres si se pasan)
  --names   Lista separada por comas con nombres de columnas (si se pasa, se usan esos nombres)
  --len     Longitud de los VARCHAR (por defecto 255)
  --default Valor por defecto para las columnas (por defecto '50')
  --engine  Motor de almacenamiento (por defecto InnoDB)
  --charset Juego de caracteres (por defecto utf8mb4)
"""

import argparse
import sys


def make_column_def(name, varchar_len, default_val):
    # Escapar el nombre mínimamente usando backticks
    return f"`{name}` VARCHAR({varchar_len}) NOT NULL DEFAULT '{default_val}'"


def generate_create(table, cols, names, varchar_len, default_val, engine, charset):
    if names:
        cols_list = [n.strip() for n in names.split(',') if n.strip()]
        if cols and len(cols_list) < cols:
            # rellenar con nombres automáticos
            start = len(cols_list) + 1
            cols_list += [f"col{n}" for n in range(start, cols + 1)]
        cols = len(cols_list)
    else:
        if not cols:
            raise ValueError('Debes indicar --cols o --names')
        cols_list = [f"col{n}" for n in range(1, cols + 1)]

    col_defs = []
    # If the first column is 'id' treat it as INT AUTO_INCREMENT PRIMARY KEY
    if cols_list and cols_list[0].lower() == 'id':
        col_defs.append("`id` INT(11) NOT NULL AUTO_INCREMENT")
        # remaining columns as VARCHAR
        for n in cols_list[1:]:
            col_defs.append(make_column_def(n, varchar_len, default_val))
        cols_sql = ",\n  ".join(col_defs)
        sql = (
            f"CREATE TABLE `{table}` (\n  {cols_sql},\n  PRIMARY KEY (`id`)\n) ENGINE={engine} DEFAULT CHARSET={charset};"
        )
    else:
        col_defs = [make_column_def(n, varchar_len, default_val) for n in cols_list]
        cols_sql = ",\n  ".join(col_defs)
        sql = (
            f"CREATE TABLE `{table}` (\n  {cols_sql}\n) ENGINE={engine} DEFAULT CHARSET={charset};"
        )
    return sql


def main(argv=None):
    p = argparse.ArgumentParser(description='Generador sencillo de CREATE TABLE (todos VARCHAR).')
    p.add_argument('--table', required=True, help='Nombre de la tabla a crear')
    p.add_argument('--cols', type=int, help='Número de columnas (si no usa --names)')
    p.add_argument('--names', help='Nombres de columnas separados por comas (ej: nombre,apellido,ciudad)')
    p.add_argument('--len', dest='vlen', type=int, default=255, help='Longitud del VARCHAR (por defecto 255)')
    p.add_argument('--default', dest='dval', default='50', help="Valor por defecto para cada columna (por defecto '50')")
    p.add_argument('--engine', default='InnoDB', help='Motor de almacenamiento (por defecto InnoDB)')
    p.add_argument('--charset', default='utf8mb4', help='Charset (por defecto utf8mb4)')

    args = p.parse_args(argv)

    try:
        sql = generate_create(args.table, args.cols, args.names, args.vlen, args.dval, args.engine, args.charset)
    except ValueError as e:
        p.error(str(e))

    print(sql)


if __name__ == '__main__':
    # Si no se pasan argumentos, entrar en modo interactivo
    if len(sys.argv) == 1:
        try:
            table = input('Nombre de la tabla: ').strip()
            if not table:
                print('Nombre de tabla requerido')
                sys.exit(1)

            # número total de atributos, incluyendo id
            raw = input("Número total de atributos (incluyendo 'id' como primero): ").strip()
            if not raw.isdigit() or int(raw) < 1:
                print('Número inválido')
                sys.exit(1)
            total = int(raw)

            names = []
            if total > 1:
                print("Introduce los nombres de los atributos (se te pedirá uno por línea). El primero se reservará como 'id'.")
                for i in range(2, total + 1):
                    n = input(f"Nombre del atributo #{i}: ").strip()
                    if not n:
                        print('Nombre inválido')
                        sys.exit(1)
                    names.append(n)

            # Construir lista de nombres: primero 'id', luego los introducidos
            # generate_create expects names as comma-separated string if provided
            names_arg = None
            if names:
                # prepend placeholder for id so generate_create will use these names; we'll ignore first name inside generate
                names_arg = ','.join(['id'] + names)

            # longitud fija 40 y default '50' según petición previa
            sql = generate_create(table, total, names_arg, 40, '50', 'InnoDB', 'utf8mb4')
            print('\nSQL generado:\n')
            print(sql)
        except (EOFError, KeyboardInterrupt):
            print('\nOperación cancelada')
            sys.exit(1)
    else:
        main()
