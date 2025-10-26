import { useState, useEffect } from "react";
import { useNavigate } from "react-router-dom";
import { supabase } from "@/integrations/supabase/client";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { toast } from "sonner";
import { ShoppingCart, LogOut, User, Search } from "lucide-react";
import type { Database } from "@/integrations/supabase/types";

type Medicine = Database["public"]["Tables"]["medicines"]["Row"];

const Shop = () => {
  const navigate = useNavigate();
  const [user, setUser] = useState<any>(null);
  const [medicines, setMedicines] = useState<Medicine[]>([]);
  const [filteredMedicines, setFilteredMedicines] = useState<Medicine[]>([]);
  const [searchQuery, setSearchQuery] = useState("");
  const [loading, setLoading] = useState(true);
  const [cartCount, setCartCount] = useState(0);

  useEffect(() => {
    supabase.auth.getSession().then(({ data: { session } }) => {
      if (!session) {
        navigate("/auth");
      } else {
        setUser(session.user);
        loadCartCount();
      }
    });

    const { data: { subscription } } = supabase.auth.onAuthStateChange((event, session) => {
      if (!session) {
        navigate("/auth");
      } else {
        setUser(session.user);
        loadCartCount();
      }
    });

    loadMedicines();

    return () => subscription.unsubscribe();
  }, [navigate]);

  useEffect(() => {
    const filtered = medicines.filter(medicine =>
      medicine.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
      medicine.category.toLowerCase().includes(searchQuery.toLowerCase())
    );
    setFilteredMedicines(filtered);
  }, [searchQuery, medicines]);

  const loadMedicines = async () => {
    try {
      const { data, error } = await supabase
        .from("medicines")
        .select("*")
        .order("name");

      if (error) throw error;
      setMedicines(data || []);
      setFilteredMedicines(data || []);
    } catch (error: any) {
      toast.error("Failed to load medicines");
    } finally {
      setLoading(false);
    }
  };

  const loadCartCount = async () => {
    try {
      const { count, error } = await supabase
        .from("cart_items")
        .select("*", { count: "exact", head: true });

      if (error) throw error;
      setCartCount(count || 0);
    } catch (error: any) {
      console.error("Failed to load cart count:", error);
    }
  };

  const addToCart = async (medicineId: string) => {
    try {
      // Check if item already exists in cart
      const { data: existing } = await supabase
        .from("cart_items")
        .select("*")
        .eq("medicine_id", medicineId)
        .single();

      if (existing) {
        // Update quantity
        const { error } = await supabase
          .from("cart_items")
          .update({ quantity: existing.quantity + 1 })
          .eq("id", existing.id);

        if (error) throw error;
      } else {
        // Insert new item
        const { error } = await supabase
          .from("cart_items")
          .insert({ medicine_id: medicineId, user_id: user.id, quantity: 1 });

        if (error) throw error;
      }

      toast.success("Added to cart!");
      loadCartCount();
    } catch (error: any) {
      toast.error(error.message);
    }
  };

  const handleSignOut = async () => {
    await supabase.auth.signOut();
    navigate("/");
  };

  if (loading) {
    return <div className="min-h-screen flex items-center justify-center">Loading...</div>;
  }

  return (
    <div className="min-h-screen bg-background">
      {/* Header */}
      <header className="sticky top-0 z-50 border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
        <div className="container mx-auto px-4 h-16 flex items-center justify-between">
          <h1 className="text-2xl font-bold text-primary">MEDICO</h1>
          
          <div className="flex items-center gap-4">
            <Button
              variant="ghost"
              size="icon"
              onClick={() => navigate("/cart")}
              className="relative"
            >
              <ShoppingCart className="w-5 h-5" />
              {cartCount > 0 && (
                <Badge className="absolute -top-1 -right-1 h-5 w-5 flex items-center justify-center p-0 text-xs">
                  {cartCount}
                </Badge>
              )}
            </Button>
            
            <Button variant="ghost" size="icon" onClick={() => navigate("/orders")}>
              <User className="w-5 h-5" />
            </Button>
            
            <Button variant="ghost" size="icon" onClick={handleSignOut}>
              <LogOut className="w-5 h-5" />
            </Button>
          </div>
        </div>
      </header>

      {/* Main Content */}
      <main className="container mx-auto px-4 py-8">
        {/* Search */}
        <div className="max-w-2xl mx-auto mb-8">
          <div className="relative">
            <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground" />
            <Input
              type="text"
              placeholder="Search medicines..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pl-10"
            />
          </div>
        </div>

        {/* Medicines Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          {filteredMedicines.map((medicine) => (
            <Card key={medicine.id} className="flex flex-col">
              <CardHeader>
                {medicine.image_url && (
                  <img
                    src={medicine.image_url}
                    alt={medicine.name}
                    className="w-full h-48 object-cover rounded-md mb-4"
                  />
                )}
                <CardTitle className="text-lg">{medicine.name}</CardTitle>
                <CardDescription className="line-clamp-2">{medicine.description}</CardDescription>
              </CardHeader>
              <CardContent className="flex-1">
                <div className="flex items-center justify-between mb-2">
                  <Badge variant="secondary">{medicine.category}</Badge>
                  {medicine.requires_prescription && (
                    <Badge variant="destructive">Rx</Badge>
                  )}
                </div>
                <p className="text-2xl font-bold text-primary">₹{medicine.price}</p>
                <p className="text-sm text-muted-foreground mt-1">
                  {medicine.stock > 0 ? `In Stock: ${medicine.stock}` : "Out of Stock"}
                </p>
              </CardContent>
              <CardFooter>
                <Button
                  onClick={() => addToCart(medicine.id)}
                  disabled={medicine.stock === 0}
                  className="w-full"
                >
                  Add to Cart
                </Button>
              </CardFooter>
            </Card>
          ))}
        </div>

        {filteredMedicines.length === 0 && (
          <div className="text-center py-12">
            <p className="text-muted-foreground text-lg">No medicines found</p>
          </div>
        )}
      </main>
    </div>
  );
};

export default Shop;