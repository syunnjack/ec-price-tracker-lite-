"""tkinter による最小限のGUI。取得処理は別スレッドに逃がして画面を固まらせない。"""

from __future__ import annotations

import threading
import tkinter as tk
from collections.abc import Callable
from pathlib import Path
from tkinter import filedialog, messagebox, ttk

RunJob = Callable[[str, Callable[[int, int, str], None]], Path]


class App(tk.Tk):
    def __init__(self, run_job: RunJob, default_csv: str = "targets.csv") -> None:
        super().__init__()
        self.run_job = run_job
        self.running = False
        self.title("EC価格トラッカー Lite")
        self.geometry("560x240")
        self.resizable(False, False)

        self.csv_path = tk.StringVar(value=default_csv)

        ttk.Label(self, text="監視対象CSV").pack(anchor="w", padx=16, pady=(16, 4))
        row = ttk.Frame(self)
        row.pack(fill="x", padx=16)
        ttk.Entry(row, textvariable=self.csv_path).pack(side="left", fill="x", expand=True)
        ttk.Button(row, text="選択", command=self.pick).pack(side="left", padx=(8, 0))

        self.bar = ttk.Progressbar(self, mode="determinate")
        self.bar.pack(fill="x", padx=16, pady=(16, 4))
        self.status = ttk.Label(self, text="待機中")
        self.status.pack(anchor="w", padx=16)

        self.run_button = ttk.Button(self, text="価格を取得してレポート作成", command=self.start)
        self.run_button.pack(pady=20)

    def pick(self) -> None:
        path = filedialog.askopenfilename(filetypes=[("CSVファイル", "*.csv"), ("すべてのファイル", "*.*")])
        if path:
            self.csv_path.set(path)

    def start(self) -> None:
        if self.running:
            return
        self.running = True
        self.run_button.state(["disabled"])
        threading.Thread(target=self._work, daemon=True).start()

    def _work(self) -> None:
        try:
            out = self.run_job(self.csv_path.get(), self.report_progress)
            self.after(0, lambda: messagebox.showinfo("完了", f"レポートを作成しました:\n{out}"))
            self.after(0, lambda: self.status.configure(text=f"完了: {out}"))
        except Exception as e:  # GUIなので全例外をダイアログに出す
            message = str(e)
            self.after(0, lambda: messagebox.showerror("エラー", message))
            self.after(0, lambda: self.status.configure(text="エラーが発生しました"))
        finally:
            self.after(0, self._finish)

    def _finish(self) -> None:
        self.running = False
        self.run_button.state(["!disabled"])

    def report_progress(self, done: int, total: int, label: str) -> None:
        def apply() -> None:
            self.bar.configure(maximum=max(total, 1), value=done)
            self.status.configure(text=f"{done}/{total}  {label}")

        self.after(0, apply)


def launch(run_job: RunJob, default_csv: str = "targets.csv") -> None:
    App(run_job, default_csv).mainloop()
