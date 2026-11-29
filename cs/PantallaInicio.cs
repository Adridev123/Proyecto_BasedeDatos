using Microsoft.Xna.Framework;
using Microsoft.Xna.Framework.Graphics;
using Microsoft.Xna.Framework.Input;
using System;

namespace MiPrimerJuego
{
    public class PantallaInicio
    {
        private const int MAX_NOMBRE = 12;
        private const int ALTO_FILA = 44;
        private const int ALTO_PANELES = 105 + ALTO_FILA * Ranking.Max + 15;

        private SpriteFont fuente;
        private Texture2D pixel;
        private Ranking ranking;

        private Rectangle pantalla = new Rectangle(0, 0, 1920, 1080);
        private Rectangle panelJugador = new Rectangle(250, 330, 640, ALTO_PANELES);
        private Rectangle campoNombre = new Rectangle(290, 430, 560, 80);
        private Rectangle botonJugar = new Rectangle(290, 545, 560, 70);
        private int rankingX = 1030;
        private int rankingY = 330;
        private int rankingAncho = 640;

        private Color celeste = new Color(90, 190, 220);
        private Color gris = new Color(150, 160, 180);

        private string nombreJugador = "";

        private KeyboardState teclaActual;
        private KeyboardState teclaAnterior;

        public bool InicioSolicitado { get; private set; }
        public bool SolicitaSalir { get; private set; }

        public string NombreJugador
        {
            get { return nombreJugador; }
        }

        public PantallaInicio(GameWindow ventana, SpriteFont fuente, Texture2D pixel, Ranking ranking)
        {
            this.fuente = fuente;
            this.pixel = pixel;
            this.ranking = ranking;

            ventana.TextInput += EscribirNombre;
        }

        private void EscribirNombre(object sender, TextInputEventArgs e)
        {
            if (InicioSolicitado)
                return;

            char c = e.Character;

            if (c >= 32 && c < 127 && c != ';' && nombreJugador.Length < MAX_NOMBRE)
            {
                nombreJugador += c;
            }
        }

        public void Actualizar()
        {
            teclaActual = Keyboard.GetState();

            if (Presionada(Keys.Escape))
            {
                SolicitaSalir = true;
            }

            if (Presionada(Keys.Back) && nombreJugador.Length > 0)
            {
                nombreJugador = nombreJugador.Substring(0, nombreJugador.Length - 1);
            }

            if (Presionada(Keys.Enter))
            {
                Continuar();
            }

            teclaAnterior = teclaActual;
        }

        private bool Presionada(Keys tecla)
        {
            return teclaActual.IsKeyDown(tecla) && teclaAnterior.IsKeyUp(tecla);
        }

        private void Continuar()
        {
            nombreJugador = nombreJugador.Trim();

            if (nombreJugador.Length == 0)
                nombreJugador = "Jugador";

            InicioSolicitado = true;
        }

        public void Dibujar(SpriteBatch spriteBatch)
        {
            spriteBatch.Draw(pixel, pantalla, Color.Black * 0.6f);

            DibujarTextoCentrado(spriteBatch, "DEEP SEA DIVER", pantalla, 104, Color.Black * 0.6f, 5f);
            DibujarTextoCentrado(spriteBatch, "DEEP SEA DIVER", pantalla, 100, Color.White, 5f);
            DibujarTextoCentrado(spriteBatch, "Llega a la puerta sin tocar a los peces", pantalla, 215, new Color(140, 210, 235), 1.8f);

            DibujarPanelJugador(spriteBatch);
            DibujarRanking(spriteBatch, rankingX, rankingY, rankingAncho);

            DibujarTextoCentrado(spriteBatch, "ESC para salir", pantalla, rankingY + ALTO_PANELES + 45, gris, 1.3f);
        }

        private void DibujarPanelJugador(SpriteBatch spriteBatch)
        {
            DibujarPanel(spriteBatch, panelJugador);

            DibujarTextoCentrado(spriteBatch, "TU NOMBRE", panelJugador, panelJugador.Y + 30, Color.White, 2.5f);

            spriteBatch.Draw(pixel, new Rectangle(campoNombre.X - 3, campoNombre.Y - 3, campoNombre.Width + 6, campoNombre.Height + 6), celeste);
            spriteBatch.Draw(pixel, campoNombre, Color.White);

            string texto = nombreJugador;
            if (Environment.TickCount % 1000 < 500 && nombreJugador.Length < MAX_NOMBRE)
                texto += "_";

            if (nombreJugador.Length == 0)
            {
                DibujarTexto(spriteBatch, "Jugador",
                    new Vector2(campoNombre.X + 20, campoNombre.Center.Y - fuente.LineSpacing * 2f / 2f),
                    new Color(190, 190, 200), 2f);
            }

            DibujarTexto(spriteBatch, texto,
                new Vector2(campoNombre.X + 20, campoNombre.Center.Y - fuente.LineSpacing * 2.5f / 2f),
                Color.Black, 2.5f);

            string contador = nombreJugador.Length + "/" + MAX_NOMBRE;
            float anchoContador = fuente.MeasureString(contador).X * 1.2f;
            DibujarTexto(spriteBatch, contador,
                new Vector2(campoNombre.Right - anchoContador, campoNombre.Bottom + 10), gris, 1.2f);

            Color colorBoton = new Color(40, 140, 100);
            if (Environment.TickCount % 1200 < 600)
                colorBoton = new Color(50, 170, 120);

            spriteBatch.Draw(pixel, botonJugar, colorBoton);
            DibujarTextoCentrado(spriteBatch, "ENTER para jugar", botonJugar,
                botonJugar.Center.Y - fuente.LineSpacing * 2f / 2f, Color.White, 2f);

            int x = panelJugador.X + 40;
            int ancho = panelJugador.Width - 80;
            int y = panelJugador.Y + 330;

            DibujarTexto(spriteBatch, "COMO SE JUEGA", new Vector2(x, y), celeste, 1.6f);
            spriteBatch.Draw(pixel, new Rectangle(x, y + 38, ancho, 2), celeste);

            string[] reglas = new string[5];
            reglas[0] = "Mover: W A S D";
            reglas[1] = "Cada pez: -1 vida y -" + Game1.PENALIZACION_PEZ + " puntos";
            reglas[2] = "El puntaje baja con el tiempo: apurate";
            reglas[3] = "Llegar con puntos: +" + Game1.BONUS_POR_VIDA + " por vida";
            reglas[4] = "Si perdes no entras al ranking";

            int yRegla = y + 55;
            foreach (string regla in reglas)
            {
                DibujarTextoAjustado(spriteBatch, regla, new Vector2(x, yRegla), ancho, Color.White, 1.3f);
                yRegla += 34;
            }
        }

        public void DibujarRanking(SpriteBatch spriteBatch)
        {
            DibujarRanking(spriteBatch, rankingX, rankingY, rankingAncho, null, -1);
        }

        public void DibujarRanking(SpriteBatch spriteBatch, int x, int y)
        {
            DibujarRanking(spriteBatch, x, y, 480, null, -1);
        }

        public void DibujarRanking(SpriteBatch spriteBatch, int x, int y, int ancho)
        {
            DibujarRanking(spriteBatch, x, y, ancho, null, -1);
        }

        public void DibujarRanking(SpriteBatch spriteBatch, int x, int y, int ancho, string resaltarNombre, int resaltarPuntaje)
        {
            Rectangle panel = new Rectangle(x, y, ancho, ALTO_PANELES);

            DibujarPanel(spriteBatch, panel);

            DibujarTextoCentrado(spriteBatch, "RANKING", panel, y + 18, Color.Gold, 2.5f);
            spriteBatch.Draw(pixel, new Rectangle(x + 30, y + 68, ancho - 60, 2), celeste);

            if (ranking.Cantidad == 0)
            {
                DibujarTextoCentrado(spriteBatch, "Sin puntajes todavia", panel, y + 190, gris, 1.6f);
                DibujarTextoCentrado(spriteBatch, "Se el primero!", panel, y + 235, Color.White, 1.6f);
                return;
            }

            float yEnc = y + 80;
            DibujarTexto(spriteBatch, "#", new Vector2(x + 35, yEnc), gris, 1.1f);
            DibujarTexto(spriteBatch, "NOMBRE", new Vector2(x + 95, yEnc), gris, 1.1f);

            float anchoEnc = fuente.MeasureString("PUNTOS").X * 1.1f;
            DibujarTexto(spriteBatch, "PUNTOS", new Vector2(x + ancho - 35 - anchoEnc, yEnc), gris, 1.1f);

            bool resaltado = false;

            for (int i = 0; i < ranking.Cantidad; i++)
            {
                int yFila = y + 105 + i * ALTO_FILA;
                Rectangle fila = new Rectangle(x + 15, yFila, ancho - 30, ALTO_FILA - 4);

                if (i % 2 == 0)
                    spriteBatch.Draw(pixel, fila, Color.White * 0.07f);

                if (!resaltado && resaltarNombre != null)
                {
                    if (ranking.Nombre(i) == resaltarNombre && ranking.Puntaje(i) == resaltarPuntaje)
                    {
                        resaltado = true;
                        spriteBatch.Draw(pixel, fila, celeste * 0.35f);
                    }
                }

                Color color = Color.White;
                if (i == 0) color = Color.Gold;
                else if (i == 1) color = new Color(200, 205, 215);
                else if (i == 2) color = new Color(205, 127, 50);

                float yTexto = yFila + (ALTO_FILA - 4 - fuente.LineSpacing * 1.4f) / 2f;

                DibujarTexto(spriteBatch, (i + 1).ToString(), new Vector2(x + 35, yTexto), color, 1.4f);
                DibujarTexto(spriteBatch, ranking.Nombre(i), new Vector2(x + 95, yTexto), color, 1.4f);

                string puntos = ranking.Puntaje(i).ToString();
                float anchoPuntos = fuente.MeasureString(puntos).X * 1.4f;
                DibujarTexto(spriteBatch, puntos, new Vector2(x + ancho - 35 - anchoPuntos, yTexto), color, 1.4f);
            }
        }

        private void DibujarPanel(SpriteBatch spriteBatch, Rectangle area)
        {
            spriteBatch.Draw(pixel, new Rectangle(area.X - 3, area.Y - 3, area.Width + 6, area.Height + 6), celeste);
            spriteBatch.Draw(pixel, area, new Color(15, 25, 50) * 0.95f);
        }

        private void DibujarTexto(SpriteBatch spriteBatch, string texto, Vector2 posicion, Color color, float escala)
        {
            spriteBatch.DrawString(fuente, texto, posicion, color,
                0f, Vector2.Zero, escala, SpriteEffects.None, 0f);
        }

        private void DibujarTextoAjustado(SpriteBatch spriteBatch, string texto, Vector2 posicion, float anchoMax, Color color, float escala)
        {
            float ancho = fuente.MeasureString(texto).X * escala;

            if (ancho > anchoMax)
                escala = escala * anchoMax / ancho;

            DibujarTexto(spriteBatch, texto, posicion, color, escala);
        }

        private void DibujarTextoCentrado(SpriteBatch spriteBatch, string texto, Rectangle area, float y, Color color, float escala)
        {
            float ancho = fuente.MeasureString(texto).X * escala;
            float x = area.X + (area.Width - ancho) / 2f;

            DibujarTexto(spriteBatch, texto, new Vector2(x, y), color, escala);
        }
    }
}