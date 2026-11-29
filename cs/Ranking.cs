using System;
using System.IO;

namespace MiPrimerJuego
{
    public class Ranking
    {
        public const int Max = 10;

        private string[] nombres = new string[Max + 1];
        private int[] puntajes = new int[Max + 1];
        private int cantidad = 0;
        private string ruta = Path.Combine(AppContext.BaseDirectory, "ranking.dat");

        public int Cantidad
        {
            get { return cantidad; }
        }

        public string Nombre(int i)
        {
            return nombres[i];
        }

        public int Puntaje(int i)
        {
            return puntajes[i];
        }

        public void Agregar(string nombre, int puntaje)
        {
            nombres[cantidad] = nombre;
            puntajes[cantidad] = puntaje;
            cantidad++;

            Ordenar();

            if (cantidad > Max)
                cantidad = Max;
        }

        private void Ordenar()
        {
            for (int i = 0; i < cantidad - 1; i++)
            {
                for (int j = 0; j < cantidad - 1 - i; j++)
                {
                    if (puntajes[j] < puntajes[j + 1])
                    {
                        int auxPuntaje = puntajes[j];
                        puntajes[j] = puntajes[j + 1];
                        puntajes[j + 1] = auxPuntaje;

                        string auxNombre = nombres[j];
                        nombres[j] = nombres[j + 1];
                        nombres[j + 1] = auxNombre;
                    }
                }
            }
        }

        public void Guardar()
        {
            try
            {
                string[] lineas = new string[cantidad];

                for (int i = 0; i < cantidad; i++)
                    lineas[i] = nombres[i] + ";" + puntajes[i];

                File.WriteAllLines(ruta, lineas);
            }
            catch (Exception ex)
            {
                Console.WriteLine("Error al guardar el ranking: " + ex.Message);
            }
        }

        public void Cargar()
        {
            try
            {
                if (!File.Exists(ruta))
                    return;

                string[] lineas = File.ReadAllLines(ruta);

                for (int i = 0; i < lineas.Length; i++)
                {
                    string[] partes = lineas[i].Split(';');

                    if (partes.Length == 2)
                    {
                        int puntaje;
                        if (int.TryParse(partes[1], out puntaje))
                            Agregar(partes[0], puntaje);
                    }
                }
            }
            catch (Exception ex)
            {
                Console.WriteLine("Error al leer el ranking: " + ex.Message);
            }
        }
    }
}