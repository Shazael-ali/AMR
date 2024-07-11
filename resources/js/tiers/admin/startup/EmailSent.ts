/**
 * EmailSent.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, July 10, 2024 at 04:57 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/EmailSent.vue"
import bootstrap from "../bootstrap/EmailSent"

const app = createApp("emailsent", AppComponent)
bootstrap(app)
app.mount()
