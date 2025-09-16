import itertools
import string


caracteres = string.ascii_letters + string.digits  # Letras y números
longitud_contrasena = 8


combinaciones = itertools.product(caracteres, repeat=longitud_contrasena)

# Escribe las contraseñas en un archivo
with open('contrasenas.txt', 'w') as archivo:
    for combinacion in combinaciones:
        archivo.write(''.join(combinacion) + '\n')

print("Archivo 'contrasenas.txt' creado con todas las combinaciones posibles.")