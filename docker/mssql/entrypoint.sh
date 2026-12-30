#!/bin/bash
# =================================================================================
# Arranque del contenedor mssql
# =================================================================================
# La imagen de Microsoft no avisa a SQL Server cuando Docker detiene el contenedor y
# este termina cortado a la fuerza. Aquí se le pasa el aviso para que cierre bien.
# =================================================================================

/opt/mssql/bin/launch_sqlservr.sh "$@" &
launcher=$!

trap 'pkill -TERM -P "$launcher" -x sqlservr' TERM INT

# El primer "wait" termina al recibir el aviso; el segundo espera a que SQL Server cierre.
wait "$launcher"
wait "$launcher"
