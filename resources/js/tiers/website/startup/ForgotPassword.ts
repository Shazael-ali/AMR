/**
 * ForgotPassword.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, July 3, 2024 at 04:31 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ForgotPassword.vue"
import bootstrap from "../bootstrap/ForgotPassword"

const app = createApp("forgotpassword", AppComponent)
bootstrap(app)
app.mount()
