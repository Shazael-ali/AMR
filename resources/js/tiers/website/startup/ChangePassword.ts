/**
 * ChangePassword.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, June 24, 2025 at 12:44 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ChangePassword.vue"
import bootstrap from "../bootstrap/ChangePassword"

const app = createApp("changepassword", AppComponent)
bootstrap(app)
app.mount()
