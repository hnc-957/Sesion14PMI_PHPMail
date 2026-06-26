<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo - PHPMailer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
            background: #f6f8fc;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .gmail-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            max-width: 800px;
            width: 100%;
            overflow: hidden;
            border: 1px solid #e8eaed;
        }

        .gmail-header {
            background: #fafbfc;
            padding: 18px 28px;
            border-bottom: 1px solid #e8eaed;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .gmail-header h2 {
            font-size: 20px;
            font-weight: 500;
            color: #202124;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .gmail-header .badge {
            background: #1a73e8;
            color: white;
            font-size: 11px;
            padding: 2px 12px;
            border-radius: 12px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .gmail-header .header-actions {
            display: flex;
            gap: 10px;
        }

        .gmail-header .header-actions .btn-icon {
            background: transparent;
            border: none;
            font-size: 20px;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 50%;
            transition: background 0.2s;
        }

        .gmail-header .header-actions .btn-icon:hover {
            background: #f1f3f4;
        }

        .gmail-body {
            padding: 0;
        }

        .gmail-field {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #f1f3f4;
            padding: 0 24px;
            min-height: 52px;
            transition: background 0.2s;
        }

        .gmail-field:hover {
            background: #fafbfc;
        }

        .gmail-field label {
            font-size: 13px;
            font-weight: 500;
            color: #5f6368;
            min-width: 90px;
            letter-spacing: 0.3px;
        }

        .gmail-field input,
        .gmail-field textarea {
            flex: 1;
            padding: 12px 16px;
            border: none;
            background: transparent;
            font-size: 14px;
            color: #202124;
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
            outline: none;
            resize: vertical;
        }

        .gmail-field input::placeholder,
        .gmail-field textarea::placeholder {
            color: #9aa0a6;
        }

        .gmail-field textarea {
            min-height: 120px;
            padding-top: 16px;
            line-height: 1.6;
        }

        .gmail-field-adjunto {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #f1f3f4;
            padding: 8px 24px;
            min-height: 52px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .gmail-field-adjunto label {
            font-size: 13px;
            font-weight: 500;
            color: #5f6368;
            min-width: 90px;
        }

        .gmail-field-adjunto .file-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .gmail-field-adjunto .file-wrapper input[type="file"] {
            padding: 8px 0;
            font-size: 13px;
            color: #5f6368;
            cursor: pointer;
            flex: 1;
        }

        .gmail-field-adjunto .file-wrapper input[type="file"]::file-selector-button {
            padding: 8px 20px;
            border: 1px solid #dadce0;
            border-radius: 8px;
            background: white;
            color: #3c4043;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-right: 12px;
        }

        .gmail-field-adjunto .file-wrapper input[type="file"]::file-selector-button:hover {
            background: #f8f9fa;
            border-color: #1a73e8;
        }

        .gmail-field-adjunto .info-archivo {
            font-size: 12px;
            color: #5f6368;
            background: #f1f3f4;
            padding: 4px 12px;
            border-radius: 12px;
        }

        .gmail-actions {
            padding: 16px 24px;
            background: #fafbfc;
            border-top: 1px solid #e8eaed;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .gmail-actions .btn-enviar {
            background: #1a73e8;
            color: white;
            padding: 12px 36px;
            border: none;
            border-radius: 24px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 1px 3px rgba(26, 115, 232, 0.3);
        }

        .gmail-actions .btn-enviar:hover {
            background: #1557b0;
            box-shadow: 0 2px 8px rgba(26, 115, 232, 0.4);
            transform: translateY(-1px);
        }

        .gmail-actions .btn-enviar:active {
            transform: scale(0.98);
        }

        .gmail-actions .btn-eliminar {
            background: transparent;
            color: #5f6368;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gmail-actions .btn-eliminar:hover {
            background: #f1f3f4;
        }

        .gmail-mensajes {
            padding: 12px 24px 0 24px;
        }

        .gmail-mensajes .mensaje {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .gmail-mensajes .exito {
            background: #e6f4ea;
            color: #1e7e34;
            border-left: 4px solid #34a853;
        }

        .gmail-mensajes .error {
            background: #fce8e6;
            color: #c62828;
            border-left: 4px solid #ea4335;
        }

        .gmail-footer {
            padding: 12px 24px;
            background: #fafbfc;
            border-top: 1px solid #e8eaed;
            text-align: center;
            font-size: 12px;
            color: #9aa0a6;
        }

        .gmail-footer a {
            color: #1a73e8;
            text-decoration: none;
        }

        .gmail-footer a:hover {
            text-decoration: underline;
        }

        .campo-oculto {
            display: none;
        }

        @media (max-width: 600px) {
            .gmail-field {
                flex-direction: column;
                align-items: flex-start;
                padding: 8px 16px;
            }

            .gmail-field label {
                min-width: auto;
                font-size: 12px;
                margin-top: 4px;
            }

            .gmail-field input,
            .gmail-field textarea {
                padding: 8px 0;
                width: 100%;
            }

            .gmail-field-adjunto {
                flex-direction: column;
                align-items: flex-start;
                padding: 8px 16px;
            }

            .gmail-field-adjunto label {
                min-width: auto;
            }

            .gmail-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .gmail-actions .btn-enviar {
                justify-content: center;
            }

            .gmail-actions .btn-eliminar {
                justify-content: center;
            }

            .gmail-header {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }

            .gmail-header h2 {
                font-size: 17px;
            }
        }
    </style>
</head>
<body>

    <div class="gmail-container">
        <!-- HEADER -->
        <div class="gmail-header">
            <h2>
                Nuevo mensaje
                <span class="badge">PHPMailer</span>
            </h2>
            <div class="header-actions">
                <button class="btn-icon" title="Minimizar" onclick="window.location.reload()">-</button>
                <button class="btn-icon" title="Cerrar" onclick="window.close()">X</button>
            </div>
        </div>

        <!-- MENSAJES -->
        <div class="gmail-mensajes">
            <?php if(isset($mensaje)): ?>
                <div class="mensaje exito">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="mensaje error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- FORMULARIO -->
        <form action="index.php?url=correo/enviar" method="POST" enctype="multipart/form-data">
            <div class="gmail-body">

                <!-- Campo oculto: De -->
                <input type="hidden" name="from" value="error403.hf@gmail.com">

                <!-- Campo: Para -->
                <div class="gmail-field">
                    <label>Para</label>
                    <input type="email" name="to" placeholder="destinatario@email.com" required>
                </div>

                <!-- Campo: Asunto -->
                <div class="gmail-field">
                    <label>Asunto</label>
                    <input type="text" name="subject" placeholder="Asunto del correo" required>
                </div>

                <!-- Campo: Mensaje -->
                <div class="gmail-field">
                    <label>Mensaje</label>
                    <textarea name="message" placeholder="Escribe tu mensaje aqui..." required></textarea>
                </div>

                <!-- Campo: Adjunto -->
                <div class="gmail-field-adjunto">
                    <label>Adjuntar</label>
                    <div class="file-wrapper">
                        <input type="file" name="adjunto" required>
                        <span class="info-archivo">PDF, JPG, PNG, DOCX, ZIP, TXT (max 10MB)</span>
                    </div>
                </div>

            </div>

            <!-- ACCIONES -->
            <div class="gmail-actions">
                <button type="button" class="btn-eliminar" onclick="document.querySelector('form').reset()">
                    Descartar
                </button>
                <button type="submit" class="btn-enviar">
                    Enviar
                </button>
            </div>
        </form>

        <!-- FOOTER -->
        <div class="gmail-footer">
            PHPMailer + MVC
        </div>
    </div>

</body>
</html>