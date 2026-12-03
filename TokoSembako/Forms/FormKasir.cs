using System;
using System.Collections.Generic;
using System.Data;
using System.Drawing;
using System.Drawing.Drawing2D;
using System.Drawing.Printing;
using System.Windows.Forms;
using MySql.Data.MySqlClient;
using TokoSembako.Helpers;
using TokoSembako.Controls;

namespace TokoSembako.Forms
{
    public class FormKasir : Form
    {
        private TextBox txtCari;
        private FlowLayoutPanel flowProducts;
        private Panel cartListPanel;
        private Label lblTotal, lblTotalLabel, lblChange;
        private TextBox txtBayar;
        private StyledButton btnBayar, btnCetak;
        private Label lblEmpty;

        private List<CartItem> keranjang = new List<CartItem>();
        private int lastTrxId = 0;
        private DataTable lastTrxHeader, lastTrxDetail;

        public FormKasir()
        {
            InitializeUI();
            LoadProduk();
            RefreshCartUI();
        }

        private void InitializeUI()
        {
            Text = "Kasir POS - Toko Sembako";
            Size = new Size(1280, 800);
            StartPosition = FormStartPosition.CenterScreen;
            BackColor = Theme.Slate100;
            Font = Theme.FontBody;

            // Top Header
            var header = new Panel { Dock = DockStyle.Top, Height = 70, BackColor = Color.White, Padding = new Padding(24, 12, 24, 12) };
            header.Paint += (s, e) => { using var pen = new Pen(Theme.Slate200); e.Graphics.DrawLine(pen, 0, header.Height - 1, header.Width, header.Height - 1); };

            var avatar = new Label
            {
                Text = (Session.Nama ?? "K").Substring(0, 1).ToUpper(),
                Font = new Font("Segoe UI", 14F, FontStyle.Bold),
                ForeColor = Color.White,
                BackColor = Theme.Brand500,
                Size = new Size(42, 42),
                Location = new Point(24, 14),
                TextAlign = ContentAlignment.MiddleCenter
            };
            avatar.Paint += (s, e) =>
            {
                e.Graphics.SmoothingMode = SmoothingMode.AntiAlias;
                using var path = RoundedPanel.RoundedRect(new Rectangle(0, 0, avatar.Width - 1, avatar.Height - 1), 10);
                using var brush = new SolidBrush(Theme.Brand500);
                e.Graphics.FillPath(brush, path);
                TextRenderer.DrawText(e.Graphics, avatar.Text, avatar.Font, avatar.ClientRectangle, Color.White, TextFormatFlags.HorizontalCenter | TextFormatFlags.VerticalCenter);
            };

            var lblName = new Label { Text = "Kasir: " + Session.Nama, Font = new Font("Segoe UI", 12F, FontStyle.Bold), ForeColor = Theme.Slate800, Location = new Point(76, 14), AutoSize = true };
            var lblRole = new Label { Text = "Point of Sale", Font = Theme.FontSmall, ForeColor = Theme.Brand600, Location = new Point(76, 36), AutoSize = true };

            var btnLogout = new StyledButton { Text = "Logout", Style = ButtonStyle.Outline, Width = 90, Height = 36, CornerRadius = 10, Anchor = AnchorStyles.Top | AnchorStyles.Right };
            btnLogout.Location = new Point(ClientSize.Width - 130, 16);
            header.Resize += (s, e) => btnLogout.Location = new Point(header.Width - 130, 16);
            btnLogout.Click += (s, e) => Close();

            header.Controls.AddRange(new Control[] { avatar, lblName, lblRole, btnLogout });

            // Body
            var body = new Panel { Dock = DockStyle.Fill, Padding = new Padding(20, 16, 20, 16), BackColor = Theme.Slate100 };

            // LEFT: Product Catalog (7/12)
            var leftCard = new RoundedPanel { Location = new Point(20, 16), Width = 730, Height = 660, CornerRadius = 16, Anchor = AnchorStyles.Top | AnchorStyles.Left | AnchorStyles.Bottom };
            leftCard.Padding = new Padding(20);

            var lblCatalog = new Label { Text = "Katalog Produk Sembako", Font = new Font("Segoe UI", 12F, FontStyle.Bold), ForeColor = Theme.Slate800, Location = new Point(20, 20), AutoSize = true };

            var searchBox = new Panel { Location = new Point(420, 16), Size = new Size(290, 34), BackColor = Theme.Slate50 };
            searchBox.Paint += (s, e) =>
            {
                e.Graphics.SmoothingMode = SmoothingMode.AntiAlias;
                using var path = RoundedPanel.RoundedRect(new Rectangle(0, 0, searchBox.Width - 1, searchBox.Height - 1), 10);
                using var pen = new Pen(Theme.Slate200);
                e.Graphics.DrawPath(pen, path);
            };
            txtCari = new TextBox { BorderStyle = BorderStyle.None, Location = new Point(12, 8), Width = 260, BackColor = Theme.Slate50, Font = Theme.FontBody, ForeColor = Theme.Slate800 };
            txtCari.TextChanged += (s, e) => LoadProduk(txtCari.Text);
            searchBox.Controls.Add(txtCari);

            flowProducts = new FlowLayoutPanel
            {
                Location = new Point(20, 60),
                Size = new Size(690, 580),
                AutoScroll = true,
                FlowDirection = FlowDirection.LeftToRight,
                WrapContents = true,
                BackColor = Color.White,
                Anchor = AnchorStyles.Top | AnchorStyles.Left | AnchorStyles.Bottom | AnchorStyles.Right
            };
            leftCard.Controls.AddRange(new Control[] { lblCatalog, searchBox, flowProducts });

            // RIGHT: Cart Panel (5/12)
            var rightCard = new RoundedPanel { Location = new Point(770, 16), Width = 470, Height = 660, CornerRadius = 16, Anchor = AnchorStyles.Top | AnchorStyles.Right | AnchorStyles.Bottom };

            var cartHeader = new Panel { Dock = DockStyle.Top, Height = 56, Padding = new Padding(20, 14, 20, 12) };
            cartHeader.Paint += (s, e) => { using var pen = new Pen(Theme.Slate200); e.Graphics.DrawLine(pen, 0, cartHeader.Height - 1, cartHeader.Width, cartHeader.Height - 1); };
            var lblCart = new Label { Text = "Keranjang Belanja", Font = new Font("Segoe UI", 12F, FontStyle.Bold), ForeColor = Theme.Slate800, AutoSize = true, Location = new Point(20, 16) };
            var btnClear = new StyledButton { Text = "Kosongkan", Style = ButtonStyle.Outline, Width = 90, Height = 28, CornerRadius = 8, Font = Theme.FontSmall, Location = new Point(370, 14) };
            btnClear.Click += (s, e) => { keranjang.Clear(); RefreshCartUI(); };
            cartHeader.Controls.AddRange(new Control[] { lblCart, btnClear });

            cartListPanel = new Panel { Dock = DockStyle.Fill, AutoScroll = true, Padding = new Padding(12) };

            lblEmpty = new Label { Text = "Keranjang masih kosong.\nKlik produk di sebelah kiri untuk menambahkan.", Font = Theme.FontSmall, ForeColor = Theme.Slate400, TextAlign = ContentAlignment.MiddleCenter, Dock = DockStyle.Fill, Visible = false };

            // Payment panel
            var payPanel = new Panel { Dock = DockStyle.Bottom, Height = 190, BackColor = Theme.Brand50, Padding = new Padding(20) };
            payPanel.Paint += (s, e) => { using var pen = new Pen(Theme.Brand200); e.Graphics.DrawLine(pen, 0, 0, payPanel.Width, 0); };

            lblTotalLabel = new Label { Text = "Total Bayar", Font = Theme.FontSmall, ForeColor = Theme.Slate500, Location = new Point(20, 16), AutoSize = true };
            lblTotal = new Label { Text = "Rp 0", Font = new Font("Segoe UI", 18F, FontStyle.Bold), ForeColor = Theme.Brand600, Location = new Point(20, 34), AutoSize = true };

            var lblBayarLabel = new Label { Text = "Uang Tunai", Font = Theme.FontSmall, ForeColor = Theme.Slate500, Location = new Point(20, 80), AutoSize = true };
            txtBayar = new TextBox { Location = new Point(20, 98), Width = 200, Font = Theme.FontBodyBold, BorderStyle = BorderStyle.FixedSingle, BackColor = Color.White };
            txtBayar.TextChanged += (s, e) => UpdateChange();

            var lblChangeTitle = new Label { Text = "Kembalian", Font = Theme.FontSmall, ForeColor = Theme.Slate500, Location = new Point(240, 80), AutoSize = true };
            lblChange = new Label { Text = "Rp 0", Font = Theme.FontBodyBold, ForeColor = Theme.Slate500, Location = new Point(240, 98), AutoSize = true };

            btnBayar = new StyledButton { Text = "Proses Pembayaran", Style = ButtonStyle.Primary, Location = new Point(20, 138), Width = 430, Height = 42, CornerRadius = 12, Font = new Font("Segoe UI", 11F, FontStyle.Bold), Anchor = AnchorStyles.Bottom | AnchorStyles.Left | AnchorStyles.Right };
            btnBayar.Click += BtnBayar_Click;

            btnCetak = new StyledButton { Text = "Cetak Struk Terakhir", Style = ButtonStyle.Outline, Location = new Point(20, 138), Width = 430, Height = 42, CornerRadius = 12, Visible = false, Anchor = AnchorStyles.Bottom | AnchorStyles.Left | AnchorStyles.Right };
            btnCetak.Click += BtnCetak_Click;

            payPanel.Controls.AddRange(new Control[] { lblTotalLabel, lblTotal, lblBayarLabel, txtBayar, lblChangeTitle, lblChange, btnBayar, btnCetak });

            rightCard.Controls.Add(cartListPanel);
            rightCard.Controls.Add(lblEmpty);
            rightCard.Controls.Add(cartHeader);
            rightCard.Controls.Add(payPanel);
            cartHeader.BringToFront();
            payPanel.BringToFront();

            body.Controls.AddRange(new Control[] { leftCard, rightCard });
            Controls.Add(body);
            Controls.Add(header);
        }

        private void LoadProduk(string filter = "")
        {
            try
            {
                var dt = DbHelper.ExecuteQuery(
                    "SELECT id, nama_produk, harga_produk, stok, status, (SELECT nama_kategori FROM categories c WHERE c.id = p.id_kategori) AS kategori " +
                    "FROM products p WHERE nama_produk LIKE @f ORDER BY nama_produk",
                    new MySqlParameter("@f", "%" + filter + "%"));

                flowProducts.Controls.Clear();
                foreach (DataRow row in dt.Rows)
                {
                    int id = Convert.ToInt32(row["id"]);
                    string nama = row["nama_produk"].ToString();
                    int harga = Convert.ToInt32(row["harga_produk"]);
                    int stok = Convert.ToInt32(row["stok"]);
                    string status = row["status"].ToString();
                    string kategori = row["kategori"] != DBNull.Value ? row["kategori"].ToString() : "-";

                    flowProducts.Controls.Add(BuildProductCard(id, nama, kategori, harga, stok, status));
                }
            }
            catch (Exception ex) { MessageBox.Show("Gagal memuat produk: " + ex.Message); }
        }

        private Panel BuildProductCard(int id, string nama, string kategori, int harga, int stok, string status)
        {
            bool isOut = stok <= 0;
            var card = new RoundedPanel { Size = new Size(220, 120), CornerRadius = 14, BorderColor = Theme.Slate200, Margin = new Padding(0, 0, 10, 10), BackColor = isOut ? Theme.Slate50 : Color.White };

            var lblNama = new Label { Text = nama, Font = Theme.FontBodyBold, ForeColor = isOut ? Theme.Slate400 : Theme.Slate800, Location = new Point(16, 14), AutoSize = true, MaximumSize = new Size(190, 0) };
            var lblKat = new Label { Text = kategori, Font = Theme.FontSmall, ForeColor = Theme.Slate400, Location = new Point(16, 36), AutoSize = true };

            var badge = Badge.FromStatus(status);
            badge.Size = new Size(70, 20);
            badge.Location = new Point(140, 14);
            card.Controls.Add(badge);

            var lblHarga = new Label { Text = "Rp " + harga.ToString("N0"), Font = new Font("Segoe UI", 11F, FontStyle.Bold), ForeColor = isOut ? Theme.Slate400 : Theme.Brand600, Location = new Point(16, 62), AutoSize = true };

            var btnAdd = new StyledButton
            {
                Text = isOut ? "Habis" : "+ Keranjang",
                Style = isOut ? ButtonStyle.Secondary : ButtonStyle.Primary,
                Size = new Size(130, 32),
                Location = new Point(76, 80),
                CornerRadius = 8,
                Font = Theme.FontSmallBold,
                Enabled = !isOut
            };
            btnAdd.Click += (s, e) => AddToCart(id, nama, harga, stok);

            var lblStok = new Label { Text = "Stok: " + stok, Font = Theme.FontSmall, ForeColor = Theme.Slate500, Location = new Point(16, 86), AutoSize = true };

            card.Controls.AddRange(new Control[] { lblNama, lblKat, lblHarga, lblStok, btnAdd });
            return card;
        }

        private void AddToCart(int id, string nama, int harga, int stok)
        {
            if (stok <= 0) return;
            var existing = keranjang.Find(k => k.ProdukId == id);
            if (existing != null)
            {
                if (existing.Qty >= stok) { MessageBox.Show($"Stok hanya {stok}", "Info", MessageBoxButtons.OK, MessageBoxIcon.Information); return; }
                existing.Qty++;
                existing.Subtotal = existing.Qty * existing.Harga;
            }
            else keranjang.Add(new CartItem { ProdukId = id, Nama = nama, Harga = harga, Qty = 1, Subtotal = harga });

            RefreshCartUI();
        }

        private void RefreshCartUI()
        {
            cartListPanel.Controls.Clear();
            cartListPanel.Visible = keranjang.Count > 0;
            lblEmpty.Visible = keranjang.Count == 0;
            lblEmpty.BringToFront();

            int total = 0;
            int y = 0;
            foreach (var item in keranjang)
            {
                total += item.Subtotal;
                var rowPanel = BuildCartRow(item, y);
                cartListPanel.Controls.Add(rowPanel);
                y += 78;
            }

            lblTotal.Text = "Rp " + total.ToString("N0");
            UpdateChange();
        }

        private Panel BuildCartRow(CartItem item, int y)
        {
            var row = new Panel { Location = new Point(8, y), Size = new Size(420, 70), BackColor = Color.White };
            row.Paint += (s, e) => { using var pen = new Pen(Theme.Slate100); e.Graphics.DrawLine(pen, 0, row.Height - 1, row.Width, row.Height - 1); };

            var initials = new Label { Text = item.Nama.Length >= 2 ? item.Nama.Substring(0, 2).ToUpper() : item.Nama.ToUpper(), Font = Theme.FontSmallBold, ForeColor = Theme.Brand600, BackColor = Theme.Brand50, Location = new Point(6, 12), Size = new Size(42, 42), TextAlign = ContentAlignment.MiddleCenter };
            var lblNama = new Label { Text = item.Nama, Font = Theme.FontBodyBold, ForeColor = Theme.Slate800, Location = new Point(56, 10), AutoSize = true };
            var lblHarga = new Label { Text = "Rp " + item.Harga.ToString("N0"), Font = Theme.FontSmall, ForeColor = Theme.Brand600, Location = new Point(56, 30), AutoSize = true };

            var qtyPanel = new Panel { Location = new Point(56, 46), Size = new Size(110, 22), BackColor = Theme.Slate50 };
            var btnMinus = new Button { Text = "âˆ’", Font = new Font("Segoe UI", 10F, FontStyle.Bold), Location = new Point(0, 0), Size = new Size(28, 22), FlatStyle = FlatStyle.Flat, BackColor = Theme.Slate50, ForeColor = Theme.Slate700 };
            btnMinus.FlatAppearance.BorderSize = 0;
            btnMinus.Click += (s, e) => { item.Qty--; if (item.Qty <= 0) keranjang.Remove(item); else item.Subtotal = item.Qty * item.Harga; RefreshCartUI(); };
            var lblQty = new Label { Text = item.Qty.ToString(), Font = Theme.FontSmallBold, ForeColor = Theme.Slate800, Location = new Point(28, 3), Size = new Size(54, 18), TextAlign = ContentAlignment.MiddleCenter };
            var btnPlus = new Button { Text = "+", Font = new Font("Segoe UI", 10F, FontStyle.Bold), Location = new Point(82, 0), Size = new Size(28, 22), FlatStyle = FlatStyle.Flat, BackColor = Theme.Slate50, ForeColor = Theme.Brand600 };
            btnPlus.FlatAppearance.BorderSize = 0;
            btnPlus.Click += (s, e) => { item.Qty++; item.Subtotal = item.Qty * item.Harga; RefreshCartUI(); };
            qtyPanel.Controls.AddRange(new Control[] { btnMinus, lblQty, btnPlus });

            var lblSub = new Label { Text = "Rp " + item.Subtotal.ToString("N0"), Font = Theme.FontBodyBold, ForeColor = Theme.Slate800, Location = new Point(320, 22), Size = new Size(90, 20), TextAlign = ContentAlignment.MiddleRight };

            row.Controls.AddRange(new Control[] { initials, lblNama, lblHarga, qtyPanel, lblSub });
            return row;
        }

        private void UpdateChange()
        {
            int total = 0;
            foreach (var k in keranjang) total += k.Subtotal;
            int bayar = int.TryParse(txtBayar.Text, out int b) ? b : 0;
            int kembali = Math.Max(0, bayar - total);
            lblChange.Text = "Rp " + kembali.ToString("N0");
            lblChange.ForeColor = bayar >= total && total > 0 ? Theme.Emerald600 : Theme.Slate400;
        }

        private void BtnBayar_Click(object sender, EventArgs e)
        {
            if (keranjang.Count == 0) { MessageBox.Show("Keranjang kosong."); return; }
            int total = 0; foreach (var k in keranjang) total += k.Subtotal;
            int bayar = int.TryParse(txtBayar.Text, out int b) ? b : 0;
            if (bayar < total) { MessageBox.Show("Uang bayar kurang."); return; }

            try
            {
                string nomorUnik = "TRX-" + DateTime.Now.ToString("yyyyMMddHHmmss");
                string qHeader = @"INSERT INTO transactions (nomor_unik, total_harga, uang_bayar, uang_kembali, id_user)
                                  VALUES (@nomor, @total, @bayar, @kembali, @uid);
                                  SELECT LAST_INSERT_ID();";
                object idObj = DbHelper.ExecuteScalar(qHeader,
                    new MySqlParameter("@nomor", nomorUnik),
                    new MySqlParameter("@total", total),
                    new MySqlParameter("@bayar", bayar),
                    new MySqlParameter("@kembali", bayar - total),
                    new MySqlParameter("@uid", Session.UserId));
                int trxId = Convert.ToInt32(idObj);

                foreach (var k in keranjang)
                {
                    DbHelper.ExecuteNonQuery(@"INSERT INTO transaction_details (id_transaction, id_produk, qty, harga_satuan, subtotal)
                                               VALUES (@tid, @pid, @qty, @harga, @sub)",
                        new MySqlParameter("@tid", trxId),
                        new MySqlParameter("@pid", k.ProdukId),
                        new MySqlParameter("@qty", k.Qty),
                        new MySqlParameter("@harga", k.Harga),
                        new MySqlParameter("@sub", k.Subtotal));

                    DbHelper.ExecuteNonQuery("UPDATE products SET stok = stok - @qty WHERE id = @pid",
                        new MySqlParameter("@qty", k.Qty),
                        new MySqlParameter("@pid", k.ProdukId));
                }

                lastTrxId = trxId;
                lastTrxHeader = DbHelper.ExecuteQuery("SELECT * FROM transactions WHERE id = @id", new MySqlParameter("@id", trxId));
                lastTrxDetail = DbHelper.ExecuteQuery(@"SELECT p.nama_produk, td.qty, td.harga_satuan, td.subtotal
                                                        FROM transaction_details td JOIN products p ON td.id_produk = p.id
                                                        WHERE td.id_transaction = @id", new MySqlParameter("@id", trxId));

                MessageBox.Show("Pembayaran berhasil!\nTotal: Rp " + total.ToString("N0") + "\nKembalian: Rp " + (bayar - total).ToString("N0"), "Sukses", MessageBoxButtons.OK, MessageBoxIcon.Information);
                btnBayar.Visible = false;
                btnCetak.Visible = true;
                btnCetak.BringToFront();
                keranjang.Clear();
                txtBayar.Text = "";
                RefreshCartUI();
                LoadProduk(txtCari.Text);
            }
            catch (Exception ex) { MessageBox.Show("Error transaksi: " + ex.Message); }
        }

        private void BtnCetak_Click(object sender, EventArgs e)
        {
            if (lastTrxId == 0) return;
            var pd = new PrintDocument();
            pd.PrintPage += PrintStruk;
            var preview = new PrintPreviewDialog { Document = pd, Width = 400, Height = 600 };
            preview.ShowDialog();
            btnCetak.Visible = false;
            btnBayar.Visible = true;
            btnBayar.BringToFront();
        }

        private void PrintStruk(object sender, PrintPageEventArgs e)
        {
            Graphics g = e.Graphics;
            Font f = new Font("Courier New", 10);
            float y = 10, x = 10;
            g.DrawString("TOKO SEMBAKO BERKAH", new Font("Courier New", 12, FontStyle.Bold), Brushes.Black, x, y); y += 20;
            g.DrawString("--------------------------------", f, Brushes.Black, x, y); y += 18;
            if (lastTrxHeader != null && lastTrxHeader.Rows.Count > 0)
            {
                var h = lastTrxHeader.Rows[0];
                g.DrawString($"ID Transaksi : {h["nomor_unik"]}", f, Brushes.Black, x, y); y += 15;
                g.DrawString($"Tanggal      : {Convert.ToDateTime(h["created_at"]):dd-MM-yyyy HH:mm}", f, Brushes.Black, x, y); y += 15;
                g.DrawString($"Kasir        : {Session.Nama}", f, Brushes.Black, x, y); y += 18;
                g.DrawString("--------------------------------", f, Brushes.Black, x, y); y += 18;
                foreach (DataRow d in lastTrxDetail.Rows)
                {
                    g.DrawString($"{d["nama_produk"]} x{d["qty"]}", f, Brushes.Black, x, y);
                    g.DrawString($"Rp {Convert.ToInt32(d["subtotal"]):N0}", f, Brushes.Black, x + 180, y); y += 15;
                }
                g.DrawString("--------------------------------", f, Brushes.Black, x, y); y += 18;
                g.DrawString($"Total        : Rp {Convert.ToInt32(h["total_harga"]):N0}", f, Brushes.Black, x, y); y += 15;
                g.DrawString($"Bayar        : Rp {Convert.ToInt32(h["uang_bayar"]):N0}", f, Brushes.Black, x, y); y += 15;
                g.DrawString($"Kembalian    : Rp {Convert.ToInt32(h["uang_kembali"]):N0}", f, Brushes.Black, x, y); y += 20;
                g.DrawString("Terima kasih!", f, Brushes.Black, x, y);
            }
        }
    }

    public class CartItem
    {
        public int ProdukId { get; set; }
        public string Nama { get; set; } = "";
        public int Harga { get; set; }
        public int Qty { get; set; }
        public int Subtotal { get; set; }
    }
}
